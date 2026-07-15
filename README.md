# منصة إدارة الأبحاث (النشر، المراجعة، الإستشهادات)
==========================

### Overview & Project Purpose

منصة إدارة الأبحاث (النشر، المراجعة، الإستشهادات) هي منصة إلكترونية تهدف إلى تسهيل عملية إدارة الأبحاث العلمية من خلال توفير أدوات متكاملة للنشر، المراجعة، والإستشهادات. تهدف المنصة إلى تعزيز جودة الأبحاث العلمية وتسهيل عملية نشرها.

### Project Structure Mapping


.
├── docker-compose.yml
├── .env
├── app
│   ├── config
│   │   └── database.php
│   ├── controllers
│   │   └── ResearchController.php
│   ├── models
│   │   └── Research.php
│   ├── routes
│   │   └── web.php
│   └── views
│       └── research
│           └── index.blade.php
├── database
│   ├── migrations
│   │   └── 2022_01_01_000000_create_researches_table.php
│   └── seeds
│       └── DatabaseSeeder.php
├── public
│   └── index.php
└── tests
    └── Feature
        └── ResearchTest.php


### Running the Environment using Docker-Compose

1. Ensure you have Docker and Docker-Compose installed on your system.
2. Clone the repository using `git clone https://github.com/your-username/your-repo-name.git`.
3. Navigate to the project directory using `cd your-repo-name`.
4. Create a new file named `.env` and add the following environment variables:
makefile
DB_HOST=database
DB_PORT=3306
DB_DATABASE=research
DB_USERNAME=root
DB_PASSWORD=password

5. Run the following command to build and start the containers:
bash
docker-compose up -d

6. Once the containers are running, you can access the application using `http://localhost` in your web browser.

### Modules, Tables, and Roles

#### Modules

*   Research: module for managing research papers
*   Review: module for managing research paper reviews
*   Citation: module for managing research paper citations

#### Tables

*   researches: table for storing research papers
*   reviews: table for storing research paper reviews
*   citations: table for storing research paper citations
*   users: table for storing user information
*   roles: table for storing user roles

#### Roles

*   Admin: role for administrators
*   Editor: role for editors
*   Author: role for authors
*   Reviewer: role for reviewers

### Contact Developer Details

*   Name: [Your Name]
*   Email: [your-email@example.com](mailto:your-email@example.com)
*   GitHub: [your-username](https://github.com/your-username)
*   Phone: [Your Phone Number]

Note: Replace `[Your Name]`, `[your-email@example.com]`, `[your-username]`, and `[Your Phone Number]` with your actual details.

---

## 📧 للتواصل (Contact)
almednyakrm@gmail.com
