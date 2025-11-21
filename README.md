# Laravel Backend Developer Assignment

This project is completed as part of a Backend Developer Assignment.  
It includes a  landing page a lead form, MySQL database integration, CRUD operations

---

##  Project Features

###  Landing Page (Figma → Laravel Conversion)
- Fully responsive landing page UI  
- Built using Blade + Tailwind/Bootstrap  
- Lead Capture Form:
  - Name
  - Email
  - Mobile
  - Message
- Form Validation  
- Successful submission stores data inside MySQL  
- Shows success and error messages  

---

###  CRUD Dashboard (Backend)
- List all leads
- Create new lead
- Edit lead
- Update lead
- Delete lead
- Paginated table listing


##  Tech Stack Used
- Laravel 10+  
- PHP 8+  
- MySQL  
- Tailwind CSS / Bootstrap  
- Blade Templates  



##  Folder Structure
Standard Laravel structure:

app/
bootstrap/
config/
database/
public/
resources/
routes/
storage/
vendor/
artisan
composer.json
package.json




##  Installation & Setup

Follow these steps to run the project locally:

###  Clone the Repository
```bash
1git clone https://github.com/YOUR_USERNAME/YOUR_REPOSITORY.git
cd YOUR_REPOSITORY
2 Install Backend Dependencies
bash
Copy code
composer install
3 Create .env File
bash
Copy code
cp .env.example .env
4 Generate Application Key
bash
Copy code
php artisan key:generate
5 Configure Database (.env)
Example:

makefile
Copy code
DB_DATABASE=laravel_assignment
DB_USERNAME=root
DB_PASSWORD=
6 Run Migrations
bash
Copy code
php artisan migrate
7 Install Frontend Dependencies (If using Tailwind)
bash
Copy code
npm install
npm run dev
8 Start Development Server
bash
Copy code
php artisan serve
