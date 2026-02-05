import os
import re
import json
import sys
import datetime
import fitz  # PyMuPDF
import docx
import spacy
import base64
# from sentence_transformers import SentenceTransformer, util

# Load spaCy model
nlp = spacy.load("en_core_web_sm")

# # Load transformer model for semantic similarity
# model = SentenceTransformer("all-MiniLM-L6-v2")

#  Utility Functions 

def extract_text(file_path):
    """Extract text from PDF or DOCX."""
    text = ""
    ext = os.path.splitext(file_path)[1].lower()
    if ext == ".pdf":
        with fitz.open(file_path) as doc:
            for page in doc:
                text += page.get_text()
    elif ext == ".docx":
        doc = docx.Document(file_path)
        for para in doc.paragraphs:
            text += para.text + "\n"
    else:
        raise ValueError("Unsupported file format.")
    return text.strip()

def extract_name(text):
    """Use spaCy to extract probable person name."""
    doc = nlp(text)
    for ent in doc.ents:
        if ent.label_ == "PERSON":
            return ent.text
    # fallback: first line
    lines = text.strip().split("\n")
    return lines[0] if lines else ""

def extract_email(text):
    match = re.search(r"[\w\.-]+@[\w\.-]+\.\w+", text)
    return match.group(0) if match else ""

def extract_phone(text):
    match = re.search(r"(\+?\d[\d\-\s]{8,}\d)", text)
    return match.group(0) if match else ""

def extract_skills(text, skill_list):
    """Find exact skills + semantic similar ones."""
    found = []
    text_lower = text.lower()

    # 1 Exact matches
    for skill in skill_list:
        if skill.lower() in text_lower:
            found.append(skill)

    # 2 Semantic matching (intelligent)
    # text_sentences = text.split("\n")
    # skill_embeddings = model.encode(skill_list, convert_to_tensor=True)
    # sentence_embeddings = model.encode(text_sentences, convert_to_tensor=True)
    # cosine_scores = util.cos_sim(skill_embeddings, sentence_embeddings)

    # for i, skill in enumerate(skill_list):
    #     max_score = float(cosine_scores[i].max())
    #     if max_score > 0.65 and skill not in found:
    #         found.append(skill)

    return list(set(found))

def calculate_score(required_skills, found_skills):
    """Calculate skill match percentage."""
    if not required_skills:
        return 0
    matched = len(set(required_skills) & set(found_skills))
    return round((matched / len(required_skills)) * 100, 2)

# --------------- Main Processing ---------------

def process_resume(application_id, company_id, job_id, file_path, required_skills):
    # log_dir = "C:/Xampp/htdocs/ai_recruitx/storage/logs" old
    # new below two line
    BASE_PATH = os.path.abspath(os.path.join(os.path.dirname(__file__), ".."))
    log_dir = os.path.join(BASE_PATH, "storage", "logs")
    os.makedirs(log_dir, exist_ok=True)
    log_file = os.path.join(log_dir, "python_debug.log")

    with open(log_file, "a", encoding="utf-8") as log:
        log.write(f"\n[{datetime.datetime.now()}] Application ID: {application_id}\n")

        if not os.path.exists(file_path):
            log.write(f"[warn] Resume not found: {file_path}\n")
            return

        # Extract resume text
        text = extract_text(file_path)

        # Extract data
        name = extract_name(text)
        email = extract_email(text)
        phone = extract_phone(text)
        found_skills = extract_skills(text, required_skills)
        match_score = calculate_score(required_skills, found_skills)

        # Folder organization: company/job/date
        date_folder = datetime.date.today().strftime("%Y-%m-%d")
        # base_folder = f"C:/Xampp/htdocs/ai_recruitx/storage/app/private/reports/company_{company_id}/job_{job_id}/{date_folder}"
        base_folder = os.path.join(
        BASE_PATH,
        "storage",
        "app",
        "private",
        "reports",
        f"company_{company_id}",
        f"job_{job_id}",
        date_folder
        )

        os.makedirs(base_folder, exist_ok=True)

        # Save reports
        report_path = os.path.join(base_folder, f"report_{application_id}.txt")
        json_path = os.path.join(base_folder, f"report_{application_id}.json")

        report_content = (
            f"Application ID: {application_id}\n"
            f"Company ID: {company_id}\n"
            f"Job ID: {job_id}\n"
            f"Name: {name}\n"
            f"Email: {email}\n"
            f"Phone: {phone}\n"
            f"Skills Found: {', '.join(found_skills)}\n"
            f"Match Score: {match_score}%\n"
            f"Resume Path: {file_path}\n"
        )

        with open(report_path, "w", encoding="utf-8") as f:
            f.write(report_content)

        result_json = {
            "application_id": application_id,
            "company_id": company_id,
            "job_id": job_id,
            "name": name,
            "email": email,
            "phone": phone,
            "skills_found": found_skills,
            "match_score": match_score,
            "report_path": report_path.replace("\\", "/"),
        }

        with open(json_path, "w", encoding="utf-8") as f:
            json.dump(result_json, f, indent=4)

        log.write(f"[ok] Report saved to {report_path}\n")
        log.write(f"[ok] JSON saved to {json_path}\n")

    print(json.dumps(result_json, indent=4))


# --------------- Entry Point ---------------
if __name__ == "__main__":
    try:
        # Arguments from Laravel
        # args = json.loads(sys.argv[1])
        args = json.loads(base64.b64decode(sys.argv[1]).decode('utf-8'))
        application_id = args.get("application_id")
        company_id = args.get("company_id")
        job_id = args.get("job_id")
        file_path = args.get("file_path")
        required_skills = args.get("required_skills", [])

        process_resume(application_id, company_id, job_id, file_path, required_skills)

    except Exception as e:
        print(json.dumps({"error": str(e)}))
