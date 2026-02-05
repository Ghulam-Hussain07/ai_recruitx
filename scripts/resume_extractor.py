import fitz  # PyMuPDF
import os
import re
import spacy
import json
import base64
import sys
from docx import Document

# Load spaCy model for NLP
nlp = spacy.load("en_core_web_sm")

# 0ld function 
# def load_user_inputs(json_input):
#     """Parse user requirements from JSON"""
#     data = json.loads(json_input)
#     return {
#         'required_skills': [skill.lower() for skill in data['skills']],
#         'min_experience': int(data['min_experience']),  # <- FIX: matching  input
#         'education_level': data['education_level'].lower(),
#         'education_field': data['education_field'].lower(),
#         'job_title': data.get('job_title', '')  # job title help in repoting
#     }

# new load function with base64 encoding

def load_user_inputs(encoded_json):
    """Load Base64-encoded JSON from Laravel"""
    try:
        # Decode from Base64 first
        decoded_json = base64.b64decode(encoded_json).decode('utf-8')
        data = json.loads(decoded_json)
        return {
            'required_skills': [skill.lower() for skill in data['skills']],
            'min_experience': int(data['min_experience']),
            'education_level': data['education_level'].lower(),
            'education_field': data['education_field'].lower(),
            'job_title': data.get('job_title', '')
        }
    except Exception as e:
        print(f"[error] Error decoding input: {str(e)}")
        sys.exit(1)

def extract_text(file_path):
    """Extract text based on file type"""
    if file_path.endswith('.pdf'):
        doc = fitz.open(file_path)
        text = ""
        for page in doc:
            text += page.get_text() + "\n"
        doc.close()
        return text
    elif file_path.endswith('.docx'):
        doc = Document(file_path)
        return "\n".join([para.text for para in doc.paragraphs])
    return ""
INVALID_NAMES = {"visa status", "current location", "address"}

def extract_contact_info(text):
    """Extract name, email, phone"""
    name = "Not Found"
    # Try explicit Name:
    name_match = re.search(r'(?i)^name[:\s]+([A-Za-z ,.\'-]+)', text, re.MULTILINE)
    if name_match:
        name_candidate = name_match.group(1).strip()
        if name_candidate.lower() not in INVALID_NAMES:
            name = name_candidate
    else:
        # fallback: spaCy entities filtered
        doc = nlp(text[:500])
        for ent in doc.ents:
            if ent.label_ == "PERSON" and len(ent.text.split()) >= 2:
                candidate = ent.text.strip()
                if candidate.lower() not in INVALID_NAMES:
                    name = candidate
                    break



    email = re.search(r'\b[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Z|a-z]{2,}\b', text)
    phone = re.search(r'(\+?\d{1,3}[-.\s]?)?\(?\d{3}\)?[-.\s]?\d{3}[-.\s]?\d{4}', text)
    
            
    return {
         'name': name,
         'email': email.group(0) if email else "Not Found",
         'phone': phone.group(0) if phone else "Not Found"
     }

def extract_skills(text, required_skills):
    """Extract skills and match with requirements"""
    skills_section = re.search(r'(?i)(?:skills|technical skills|competencies)[:\n](.*?)(?:\n\n|\n[A-Z]|$)', text, re.DOTALL)
    found_skills = []
    matched_skills = []
    
    if skills_section:
        skills_text = skills_section.group(1)
        found_skills = list(set(re.findall(r'[A-Za-z\+\#\.]+(?: [A-Za-z\+\#\.]+)*', skills_text)))
    
    matched_skills = [skill for skill in found_skills 
                     if any(req_skill in skill.lower() for req_skill in required_skills)]
    
    return {
        'all_skills': found_skills,
        'matched_skills': matched_skills,
        'match_percentage': len(matched_skills)/len(required_skills)*100 if required_skills else 0
    }

def extract_experience(text, min_exp):
    """Extract and evaluate experience"""
    exp_years = 0
    exp_section = re.search(r'(?i)(?:experience|work history)[:\n](.*?)(?:\n\n|\n[A-Z]|$)', text, re.DOTALL)
    
    if exp_section:
        exp_text = exp_section.group(1)
        year_matches = re.finditer(r'(\d+)\+?\s*(?:years?|yrs?)', exp_text, re.IGNORECASE)
        exp_years = max([int(m.group(1)) for m in year_matches] or [0])
    
    return {
        'years': exp_years,
        'meets_requirement': exp_years >= min_exp
    }

# # new code enter here changes temp but may be need to changes in the controller and job also 

# def normalize_text(text):
#     text = text.lower()
#     text = re.sub(r'[^a-z0-9\s]', '', text)  # remove punctuation
#     text = re.sub(r'\s+', '-', text.strip())  # replace spaces with hyphens
#     return text

# # Degree synonyms mapping
# degree_keywords = {
#     "high-school": ["high-school", "secondary-school", "highschool"],
#     "bachelors": ["bachelors", "bachelor", "bs", "bsc", "bsit", "bcs", "b-tech", "btech", "undergraduate"],
#     "masters": ["masters", "msc", "ms", "m-tech", "mtech", "postgraduate"],
#     "phd": ["phd", "doctorate", "dr", "dphil"]
# }

# def extract_education(text, req_level, req_field):
#     edu_section = re.search(r'(?i)(?:education|academic background)[:\n](.*?)(?:\n\n|\n[A-Z]|$)', text, re.DOTALL)
    
#     level_match = field_match = False

#     if edu_section:
#         edu_text = edu_section.group(1)
#         normalized_edu_text = normalize_text(edu_text)

#         # Check degree match using synonyms
#         degree_variants = degree_keywords.get(req_level.lower(), [req_level.lower()])
#         level_match = any(variant in normalized_edu_text for variant in degree_variants)

#         # Normalize field comparison
#         normalized_req_field = normalize_text(req_field)
#         field_match = normalized_req_field in normalized_edu_text

#     return {
#         'level_match': level_match,
#         'field_match': field_match
#     }


# comented for testing only the new code then 
def extract_education(text, req_level, req_field):
    """Extract and evaluate education"""
    edu_section = re.search(r'(?i)(?:education|academic background)[:\n](.*?)(?:\n\n|\n[A-Z]|$)', text, re.DOTALL)
    level_match = field_match = False
    
    if edu_section:
        edu_text = edu_section.group(1)
        level_match = req_level in edu_text.lower()
        field_match = req_field in edu_text.lower()
    
    return {
        'level_match': level_match,
        'field_match': field_match
    }

def process_resume(file_path, requirements):
    """Process a single resume file"""
    text = extract_text(file_path)
    if not text:
        return None
    
    contact = extract_contact_info(text)
    skills = extract_skills(text, requirements['required_skills'])
    experience = extract_experience(text, requirements['min_experience'])
    education = extract_education(text, requirements['education_level'], requirements['education_field'])
    
    overall_match = (
        skills['match_percentage'] >= 50 and 
        experience['meets_requirement'] and 
        education['level_match'] and 
        education['field_match']  # <- FIX: require field match too
    )
    
    return {
        'filename': os.path.basename(file_path),
        **contact,
        'skills': skills,
        'experience': experience,
        'education': education,
        'overall_match': overall_match
    }

def generate_report(results, requirements):
    """Generate consolidated text report"""
    report = []
    
    report.append("="*80)
    report.append(f"JOB POSITION: {requirements.get('job_title', '')}")
    report.append(f"REQUIRED SKILLS: {', '.join(requirements['required_skills'])}")
    report.append(f"MINIMUM EXPERIENCE: {requirements['min_experience']} years")
    report.append(f"EDUCATION: {requirements['education_level'].title()} in {requirements['education_field'].title()}")
    report.append("="*80)
    report.append("")
    
    for i, res in enumerate(results, 1):
        report.append("-"*80)
        report.append(f"RESUME #{i}: {res['filename']}")
        report.append(f"NAME: {res['name']}")
        report.append(f"EMAIL: {res['email']}")
        report.append(f"PHONE: {res['phone']}")
        
        report.append("\nSKILLS:")
        report.append(f"- Found: {', '.join(res['skills']['all_skills'])}")
        report.append(f"- Matches: {', '.join(res['skills']['matched_skills']) or 'None'}")
        report.append(f"- Match Score: {res['skills']['match_percentage']:.1f}%")
        
        exp_status = "✓" if res['experience']['meets_requirement'] else "✗"
        report.append(f"\nEXPERIENCE: {exp_status} {res['experience']['years']} years")
        
        edu_status = ("✓" if res['education']['level_match'] else "✗") + " Level"
        edu_status += ", " + ("✓" if res['education']['field_match'] else "✗") + " Field"
        report.append(f"EDUCATION: {edu_status}")
        
        report.append(f"\nOVERALL MATCH: {'✓' if res['overall_match'] else '✗'}")
    
    return "\n".join(report)
# old if main
# if __name__ == "__main__":
    # Get inputs
    user_input_json = sys.argv[1]
    resume_files_json = sys.argv[2]
    output_file = sys.argv[3] if len(sys.argv) > 3 else "resume_report.txt"
    
    # Load
    requirements = load_user_inputs(user_input_json)
    resume_files = json.loads(resume_files_json)  # Expecting list of files
    
    # Process
    results = []
    for file_path in resume_files:
        if file_path.lower().endswith(('.pdf', '.docx')):
            result = process_resume(file_path, requirements)
            if result:
                results.append(result)
    
    # Report
    report = generate_report(results, requirements)
    with open(output_file, 'w', encoding='utf-8') as f:
        f.write(report)
    
    print(f"Report generated: {output_file}")

if __name__ == "__main__":
    try:
        # Get Base64-encoded inputs
        encoded_user_input = sys.argv[1]
        encoded_file_list = sys.argv[2]
        output_file = sys.argv[3] if len(sys.argv) > 3 else "resume_report.txt"
        
        # ================= DECODING =================
        decoded_user_json = base64.b64decode(encoded_user_input).decode('utf-8')
        decoded_files_json = base64.b64decode(encoded_file_list).decode('utf-8')
        user_data = json.loads(decoded_user_json)
        resume_files = json.loads(decoded_files_json)
        # ============================================
        
        # Transform to your expected format
        requirements = {
            'required_skills': [skill.lower() for skill in user_data['skills']],
            'min_experience': int(user_data['min_experience']),
            'education_level': user_data['education_level'].lower(),
            'education_field': user_data['education_field'].lower(),
            'job_title': user_data.get('job_title', '')
        }
        
        # PROCESSING (YOUR ORIGINAL LOGIC)
        results = []
        for file_path in resume_files:
            if file_path.lower().endswith(('.pdf', '.docx')):
                if result := process_resume(file_path, requirements):
                    results.append(result)
        
        # REPORT GENERATION (UNCHANGED)
        with open(output_file, 'w', encoding='utf-8') as f:
            f.write(generate_report(results, requirements))
        
        print(f"[ok] Success! Report saved to {output_file}")
        
    except Exception as e:
        print(f"[ERROR] Critical error: {str(e)}", file=sys.stderr)
        sys.exit(1)

        
      

        
        
   