import sys, base64, json, os, re, fitz
from docx import Document

# ---------- Utility Functions ----------
def extract_text_from_pdf(file_path):
    text = ""
    try:
        with fitz.open(file_path) as pdf:
            for page in pdf:
                text += page.get_text("text")
    except Exception as e:
        print(f"[error] PDF extraction failed: {e}")
    return text

def extract_text_from_docx(file_path):
    text = ""
    try:
        doc = Document(file_path)
        for para in doc.paragraphs:
            text += para.text + "\n"
    except Exception as e:
        print(f"[error] DOCX extraction failed: {e}")
    return text

def extract_text(file_path):
    ext = os.path.splitext(file_path)[1].lower()
    if ext == ".pdf":
        return extract_text_from_pdf(file_path)
    elif ext in [".docx", ".doc"]:
        return extract_text_from_docx(file_path)
    return ""

# ---------- Regex Extractors ----------
def extract_email(text):
    match = re.search(r'[\w\.-]+@[\w\.-]+\.\w+', text)
    return match.group(0) if match else "N/A"

def extract_phone(text):
    match = re.search(r'(\+?\d{1,3}[-.\s]?)?\d{3,4}[-.\s]?\d{3}[-.\s]?\d{3,4}', text)
    return match.group(0) if match else "N/A"

def extract_name(text):
    lines = [l.strip() for l in text.split("\n") if l.strip()]
    if lines:
        return lines[0][:40]
    return "N/A"

def extract_skills(text, skill_list):
    found = []
    for skill in skill_list:
        if skill.strip().lower() in text.lower():
            found.append(skill.strip())
    return list(set(found))

def calculate_match_score(required, found):
    if not required:
        return 0
    match_count = len([s for s in found if s.lower() in [r.lower() for r in required]])
    return round((match_count / len(required)) * 100, 1)

# ---------- Main ----------
def main():
    try:
        encoded_requirements = sys.argv[1]
        encoded_files = sys.argv[2]
        report_path = sys.argv[3]

        # Decode data from Laravel
        job_requirements = json.loads(base64.b64decode(encoded_requirements).decode())
        resume_files = json.loads(base64.b64decode(encoded_files).decode())

        required_skills = [s.strip() for s in job_requirements.get("required_skills", []) if s.strip()]

        # Prepare report
        os.makedirs(os.path.dirname(report_path), exist_ok=True)
        report_lines = []
        report_lines.append("=" * 80)
        report_lines.append(f"JOB TITLE: {job_requirements.get('job_title', 'N/A')}")
        report_lines.append("REQUIRED SKILLS: " + ", ".join(required_skills))
        report_lines.append(f"MIN EXPERIENCE: {job_requirements.get('min_experience', 'N/A')} years")
        report_lines.append(f"EDUCATION: {job_requirements.get('education_level', '')} in {job_requirements.get('education_field', '')}")
        report_lines.append("=" * 80 + "\n")

        results = []

        # Loop through resumes
        for idx, resume_path in enumerate(resume_files, 1):
            if not os.path.exists(resume_path):
                print(f"[warn] Resume not found: {resume_path}")
                continue

            text = extract_text(resume_path)
            name = extract_name(text)
            email = extract_email(text)
            phone = extract_phone(text)
            found_skills = extract_skills(text, required_skills)
            score = calculate_match_score(required_skills, found_skills)

            report_lines.append("-" * 80)
            report_lines.append(f"RESUME #{idx}: {os.path.basename(resume_path)}")
            report_lines.append(f"NAME: {name}")
            report_lines.append(f"EMAIL: {email}")
            report_lines.append(f"PHONE: {phone}\n")
            report_lines.append("SKILLS:")
            report_lines.append(f"- Found: {', '.join(found_skills) if found_skills else 'None'}")
            report_lines.append(f"- Match Score: {score}%\n")
            report_lines.append(f"OVERALL MATCH: {'✓' if score >= 60 else '✗'}\n")

            results.append({
                "resume": os.path.basename(resume_path),
                "name": name,
                "email": email,
                "phone": phone,
                "found_skills": found_skills,
                "match_score": score
            })

        # Save final report
        with open(report_path, "w", encoding="utf-8") as f:
            f.write("\n".join(report_lines))
        print(f"[ok] Report saved to {report_path}")

        json_path = os.path.splitext(report_path)[0] + ".json"
        with open(json_path, "w", encoding="utf-8") as f:
            json.dump({
                "results": results,
                "requirements": job_requirements
            }, f, indent=4)
        print(f"[ok] JSON saved to {json_path}")

    except Exception as e:
        print(f"[error] Exception: {str(e)}")

if __name__ == "__main__":
    main()
