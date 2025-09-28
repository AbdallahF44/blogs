# Blogs Project 📝

A **blog application** built with **Laravel**, **Livewire**, and **Mary UI**.  
This project allows users to register, log in, create posts, add comments, and view recent comments for each post.  
It was developed as a learning project to practice building a full-stack Laravel application with dynamic and modern features.

---

## ✨ Features

- User authentication (register, login, logout) – custom-built without Breeze or Jetstream.  
- Create, edit, and delete blog posts.  
- Dynamic comments system powered by Livewire.  
- Display the two most recent comments under each post.  
- Responsive and modern UI with **Mary UI**.  
- Admin panel to manage users and blog posts.  

---

## 🛠️ Tech Stack

- [Laravel](https://laravel.com/) – PHP framework for backend development.  
- [Livewire](https://livewire.laravel.com/) – Build dynamic interfaces without writing a lot of JavaScript.  
- [Mary UI](https://mary-ui.com/) – Beautiful UI components for Livewire.  
- [MySQL](https://www.mysql.com/) – Database management system.  
- [Tailwind CSS](https://tailwindcss.com/) – Utility-first CSS framework for styling.

---

## 🚀 Getting Started

### 1. Clone the Repository
```
git clone https://github.com/AbdallahF44/blogs.git
cd blogs
```
### 2. Install Dependencies
Make sure you have Composer and Node.js installed on your machine.
```
composer install
npm install
```
### 3. Environment Configuration
Copy the .env.example file to .env and update it with your database credentials and other settings.
```
cp .env.example .env
```
Generate the application key:
```
php artisan key:generate
```
### 4. Database Setup
Run migrations to create the necessary tables:
```
php artisan migrate
```
(Optional) Seed the database with test data:
```
php artisan db:seed
```
### 5. Run the Application
Start the development server:
```
php artisan serve
```
For assets compilation:
```
npm run dev
```

---

## 🤝 Contributing
Contributions are welcome!
If you'd like to contribute:

1. Fork the repository.

2. Create a new branch:
```
git checkout -b feature-name
```
3. Make your changes and commit:
```
git commit -m "Add some feature"
```
4. Push to your branch and open a pull request.

---

## 📜 License
This project is open-source and available under the MIT License.

---

## 👨‍💻 Author
Abdallah Fawzi AbuMustafa
GitHub: @AbdallahF44
