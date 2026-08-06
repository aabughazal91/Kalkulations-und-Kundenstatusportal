Kalkulations- und Kundenstatusportal (KKmCS)

A full-stack web application.
The system simulates a real-world workflow in a web agency for project estimation, management, and customer communication.
##################################################
🚀 Overview
In many web agencies, project cost estimation and customer communication are often manual, inconsistent, and non-transparent.
This project solves that by providing a centralized Laravel-based platform where:
- customers can define their project requirements
- the system calculates estimated costs dynamically
- project progress is synchronized via an external API
- customers can track their project status in real time
##################################################
🧠 Use Case (Real Scenario)
Customer interacts with a chatbot to define project requirements
The system calculates a dynamic price based on selected features
A project is created and linked to ClickUp
The customer can log in and track progress via dashboard
##################################################
👉 This demonstrates real backend business logic, not just CRUD operations.
✨ Features
🔐 User authentication (login/register)
📊 Customer dashboard with project status
🤖 Chatbot-based project configurator
💰 Dynamic price calculation system
🔄 Integration with ClickUp API (project sync)
📈 Progress tracking system
##################################################
🛠 Tech Stack
Backend:
PHP (Laravel)
REST API Integration
Database:
MySQL / MariaDB
Frontend:
Blade Templates
JavaScript / AJAX
Bootstrap
Tools:
Git
ClickUp API

##################################################
The application follows the Laravel MVC pattern:

Models → database structure and business logic
Controllers → request handling and application logic
Views → user interface (Blade templates)
Data Flow

User → Controller → Business Logic → Database / API → Response → View

External integration:

ClickUp API for project status synchronization

#####################################################
📸 Screenshots

![Alt text](public/images/Home.png)

![Alt text](public/images/Chatbot.png)


![Alt text](public/images/Admin_Dashbord.png)

![Alt text](public/images/kunden.png)


#####################################################
⚙️ Installation
git clone https://github.com/aabughazal91/Kalkulations-und-Kundenstatusportal
cd Kalkulations-und-Kundenstatusportal

composer install
cp .env.example .env
php artisan key:generate

# configure database in .env
php artisan migrate
php artisan serve

🔌 API Integration
The system integrates with ClickUp API to:
fetch project status
map task progress
display real-time updates to customers
#####################################################
📚 What This Project Demonstrates
Building a structured backend system with Laravel
Designing relational databases from scratch
Implementing real-world business logic
Integrating external APIs into a production-like workflow
Developing a complete application from concept to implementation
🚧 Future Improvements
Role-based access control (RBAC)
REST API for external clients
Improved UI (React / Vue)
Performance and scalability optimization

###################################
👨‍💻 Author                         
Ahmad Abughazal                   
Junior Backend Developer          
                                  
📧 kontakt@aabughazal.de         
🌐 https://aabughazal.de        

⭐ If you find this project interesting, feel free to connect or reach out.
