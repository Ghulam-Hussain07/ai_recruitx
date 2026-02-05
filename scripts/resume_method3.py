import fitz  # PyMuPDF
import os
import re
import spacy
import json
import base64
import sys
from docx import Document
from sentence_transformers import SentenceTransformer, util

# Load NLP models
nlp = spacy.load("en_core_web_sm")
embedder = SentenceTransformer("sentence-transformers/all-MiniLM-L6-v2")

INVALID_NAMES = {"visa status", "current location", "address"}


def safe_get(data, keys, default=""):
    """Safely get a nested key from multiple possible options."""
    for k in keys:
        if k in data:
            return data[k]
    return default


def extract_text(file_path):
    """Extract text based on file type"""
    if file_path.endswith(".pdf"):
        doc = fitz.open(file_path)
        text = ""
        for page in doc:
            text += page.get_text() + "\n"
        doc.close()
        return text
    elif file_path.endswith(".docx"):
        doc = Document(file_path)
        return "\n".join([para.text for para in doc.paragraphs])
    return ""


def extract_contact_info(text):
    """Extract name, email, phone"""
    name = "Not Found"
    name_match = re.search(r"(?i)^name[:\s]+([A-Za-z ,.'-]+)", text, re.MULTILINE)
    if name_match:
        candidate = name_match.group(1).strip()
        if candidate.lower() not in INVALID_NAMES:
            name = candidate
    else:
        doc = nlp(text[:500])
        for ent in doc.ents:
            if ent.label_ == "PERSON" and len(ent.text.split()) >= 2:
                candidate = ent.text.strip()
                if candidate.lower() not in INVALID_NAMES:
                    name = candidate
                    break

    email = re.search(r"\b[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Z|a-z]{2,}\b", text)
    phone = re.search(r"(\+?\d{1,3}[-.\s]?)?\(?\d{3}\)?[-.\s]?\d{3}[-.\s]?\d{4}", text)

    return {
        "name": name,
        "email": email.group(0) if email else "Not Found",
        "phone": phone.group(0) if phone else "Not Found",
    }


def extract_skills(text, required_skills):
    """Extract skills: exact + semantic matching"""
    skills_section = re.search(
        r"(?i)(?:skills|technical skills|competencies)[:\n](.*?)(?:\n\n|\n[A-Z]|$)",
        text,
        re.DOTALL,
    )
    found_skills = []

    if skills_section:
        skills_text = skills_section.group(1)
        found_skills = list(set(re.findall(r"[A-Za-z\+\#\.]+(?: [A-Za-z\+\#\.]+)*", skills_text)))

    # Exact matches
    exact_matches = [
        skill for skill in found_skills if any(req in skill.lower() for req in required_skills)
    ]

    # Semantic matches
    semantic_matches = []
    if found_skills and required_skills:
        embeddings_found = embedder.encode(found_skills, convert_to_tensor=True)
        embeddings_required = embedder.encode(required_skills, convert_to_tensor=True)
        cosine_scores = util.cos_sim(embeddings_required, embeddings_found)

        for i, req in enumerate(required_skills):
            for j, candidate in enumerate(found_skills):
                if cosine_scores[i][j] >= 0.65:
                    semantic_matches.append(candidate)

    total_unique = list(set(exact_matches + semantic_matches))
    score = len(total_unique) / len(required_skills) * 100 if required_skills else 0

    return {
        "all_skills": found_skills,
        "exact_matches": exact_matches,
        "semantic_matches": list(set(semantic_matches)),
        "final_score": score,
    }


def extract_experience(text, min_exp):
    exp_years = 0
    exp_section = re.search(
        r"(?i)(?:experience|work history)[:\n](.*?)(?:\n\n|\n[A-Z]|$)", text, re.DOTALL
    )
    if exp_section:
        exp_text = exp_section.group(1)
        year_matches = re.finditer(r"(\d+)\+?\s*(?:years?|yrs?)", exp_text, re.IGNORECASE)
        exp_years = max([int(m.group(1)) for m in year_matches] or [0])
    return {"years": exp_years, "meets_requirement": exp_years >= min_exp}


def extract_education(text, req_level, req_field):
    edu_section = re.search(
        r"(?i)(?:education|academic background)[:\n](.*?)(?:\n\n|\n[A-Z]|$)",
        text,
        re.DOTALL,
    )
    level_match = field_match = False
    if edu_section:
        edu_text = edu_section.group(1).lower()
        level_match = req_level in edu_text
        field_match = req_field in edu_text
    return {"level_match": level_match, "field_match": field_match}


def process_resume(file_path, requirements):
    text = extract_text(file_path)
    if not text:
        return None
    contact = extract_contact_info(text)
    skills = extract_skills(text, requirements["required_skills"])
    experience = extract_experience(text, requirements["min_experience"])
    education = extract_education(
        text, requirements["education_level"], requirements["education_field"]
    )
    overall_match = (
        skills["final_score"] >= 50
        and experience["meets_requirement"]
        and education["level_match"]
        and education["field_match"]
    )
    return {
        "filename": os.path.basename(file_path),
        **contact,
        "skills": skills,
        "experience": experience,
        "education": education,
        "overall_match": overall_match,
    }


def generate_report(results, requirements):
    lines = [
        "=" * 80,
        f"JOB TITLE: {requirements.get('job_title', '')}",
        f"REQUIRED SKILLS: {', '.join(requirements['required_skills'])}",
        f"MIN EXPERIENCE: {requirements['min_experience']} years",
        f"EDUCATION: {requirements['education_level'].title()} in {requirements['education_field'].title()}",
        "=" * 80,
        "",
    ]
    for i, res in enumerate(results, 1):
        lines += [
            "-" * 80,
            f"RESUME #{i}: {res['filename']}",
            f"NAME: {res['name']}",
            f"EMAIL: {res['email']}",
            f"PHONE: {res['phone']}",
            "",
            f"SKILLS FOUND: {', '.join(res['skills']['all_skills'])}",
            f"EXACT MATCHES: {', '.join(res['skills']['exact_matches']) or 'None'}",
            f"SEMANTIC MATCHES: {', '.join(res['skills']['semantic_matches']) or 'None'}",
            f"MATCH SCORE: {res['skills']['final_score']:.1f}%",
            "",
            f"EXPERIENCE: {res['experience']['years']} years ({'Meets' if res['experience']['meets_requirement'] else 'Below'})",
            f"EDUCATION: {'Level OK' if res['education']['level_match'] else 'Level Mismatch'}, {'Field OK' if res['education']['field_match'] else 'Field Mismatch'}",
            "",
            f"OVERALL MATCH: {'✓' if res['overall_match'] else '✗'}",
        ]
    return "\n".join(lines)


if __name__ == "__main__":
    try:
        encoded_user_input = sys.argv[1]
        encoded_file_list = sys.argv[2]
        output_file = sys.argv[3] if len(sys.argv) > 3 else "resume_report.txt"

        # Decode JSON inputs
        user_data = json.loads(base64.b64decode(encoded_user_input).decode("utf-8"))
        resume_files = json.loads(base64.b64decode(encoded_file_list).decode("utf-8"))

        # Support both key styles (skills or required_skills)
        required_skills = safe_get(user_data, ["skills", "required_skills"], [])
        requirements = {
            "required_skills": [s.lower() for s in required_skills],
            "min_experience": int(safe_get(user_data, ["min_experience"], 0)),
            "education_level": safe_get(user_data, ["education_level"], "").lower(),
            "education_field": safe_get(user_data, ["education_field"], "").lower(),
            "job_title": safe_get(user_data, ["job_title"], ""),
        }

        results = []
        for path in resume_files:
            if os.path.exists(path):
                res = process_resume(path, requirements)
                if res:
                    results.append(res)

        # Create report directory if missing
        os.makedirs(os.path.dirname(output_file), exist_ok=True)

        # Save human-readable report
        with open(output_file, "w", encoding="utf-8") as f:
            f.write(generate_report(results, requirements))

        # Save JSON output
        json_path = output_file.replace(".txt", ".json")
        with open(json_path, "w", encoding="utf-8") as jf:
            json.dump({"results": results, "requirements": requirements}, jf, indent=4)

        print(f"[ok] Report saved to {output_file}")
        print(f"[ok] JSON saved to {json_path}")

    except Exception as e:
        print(f"[ERROR] {str(e)}")
        sys.exit(1)
