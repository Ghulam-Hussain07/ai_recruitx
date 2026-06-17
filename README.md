# AI RecruitX - Intelligent Candidate Screening & Dynamic ATS Platform

AI RecruitX is a functional, end-to-end Applicant Tracking System (ATS) built to automate the enterprise recruitment pipeline. The platform allows recruiters to dynamically generate unique Job IDs, host shareable application links, securely isolate applicant documents, and leverage Python-driven linguistic filtering to automate candidate selection and notifications.

---

## 🚀 Core Application Workflow

* **Dynamic Job Creation & Routing:** Recruiters can provision new job openings, generating a unique Job ID and a dedicated application link shareable across external networks.
* **Automated Asset Isolation:** Incoming candidate resumes are dynamically parsed and routed into dedicated, Job-ID-specific directory structures to maintain clean data organization.
* **Time-Gated Compliance:** Built-in expiration logic automatically deactivates the "Apply" interface the moment a specific job deadline passes.
* **Algorithmic Selection & Filtering:** Evaluates candidate profiles against custom rules and criteria defined by the recruiter during initial job creation.
* **Automated Transactional Communication:** Integrates automated mailing layers to instantly notify shortlisted candidates of upcoming interview schedules.

---

## 🛠️ Data Pipeline & Architecture

To ensure seamless, secure communication between the PHP ecosystem and the Python processing layer on `localhost`, the application implements an optimized data translation pipeline:

* **Laravel Backend:** Manages relational database routing, time-gated frontend states, directory generation, and core system business logic.
* **Base64 JSON Pipeline:** Data is serialized into JSON arrays and safely encoded into Base64 formats before cross-server transmission. This prevents character truncation or parsing errors when dealing with raw resume text payloads.
* **Python Microservice:** Decodes incoming Base64 JSON streams and feeds the normalized textual data into **SpaCy (NLP Library)** for semantic analysis, matching keywords against recruiter-defined parameters.
* **MySQL Database:** Anchors the data layer, mapping job criteria, candidate profiles, and application statuses.

---

## ⚙️ Local Development Setup

Ensure you have a local environment manager (such as XAMPP or Laragon) running before deployment.

### Prerequisites
* PHP >= 8.2
* Composer
* Python 3.10+
* MySQL (via XAMPP / Localhost)

### Installation Steps

1. **Clone the Repository:**
```bash
   git clone [https://github.com/Ghulam-Hussain07/ai_recruitx.git](https://github.com/Ghulam-Hussain07/ai_recruitx.git)
   cd ai_recruitx
Backend Configuration (Laravel):

Bash
   composer install
   cp .env.example .env
   php artisan key:generate
Configure your database settings in your local .env file.

Database Migration:

Bash
   php artisan migrate
Initialize Local Servers:

Launch Apache and MySQL via the XAMPP Control Panel.

Serve the application:

Bash
   php artisan serve
💡 Engineering Methodology
This project utilizes an AI-assisted development workflow. The core system architecture, database relationships, and cross-language API communications were designed and orchestrated leveraging advanced Large Language Models (LLMs) and developer agents, prioritizing systems integration, clean modular code, and rapid delivery.










<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

You may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com/)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel/)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development/)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
