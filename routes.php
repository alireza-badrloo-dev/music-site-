<?php
use App\Controller\Admin\AdminController;
use App\Controller\HomeController;
use App\MiddleWare\AdminAuthMiddleware;
use Core\Router;

// ----------------- مسیرهای عمومی -----------------
Router::get("/", HomeController::class, "index");

// آهنگ‌ها
Router::get("/music/{id}", HomeController::class, "music");
Router::post("/music/add-comment", HomeController::class, "addComment");

// آهنگ‌های ویژه
Router::get("/featured/{page}", HomeController::class, "featured");
Router::get("/featured", HomeController::class, "featured"); // پیش‌فرض page=1

// مداحی
Router::get("/madahi/{page}", HomeController::class, "madahi");
Router::get("/madahi", HomeController::class, "madahi");

// خواننده
Router::get("/artist/{id}", HomeController::class, "artist");

// جستجو
Router::get("/search", HomeController::class, "search");

// ----------------- مسیرهای ادمین -----------------
// ورود ادمین
Router::get("/admin", AdminController::class, "login");
Router::post("/admin/auth", AdminController::class, "auth");

// خروج
Router::get("/admin/logout", AdminController::class, "logout", AdminAuthMiddleware::class);

// داشبورد
Router::get("/admin/dashboard", AdminController::class, "dashboard", AdminAuthMiddleware::class);

// مدیریت آهنگ‌ها
Router::get("/admin/AddSongs", AdminController::class, "AddSongs", AdminAuthMiddleware::class);
Router::post("/admin/AddSongs", AdminController::class, "AddSongs", AdminAuthMiddleware::class);

// ویرایش آهنگ
Router::get("/admin/edit-song/{id}", AdminController::class, "editSong", AdminAuthMiddleware::class);
Router::post("/admin/edit-song/{id}", AdminController::class, "editSong", AdminAuthMiddleware::class);

// حذف آهنگ
Router::get("/admin/delete-song/{id}", AdminController::class, "deleteSong", AdminAuthMiddleware::class);

// مدیریت خواننده‌ها
Router::get("/admin/add-artist", AdminController::class, "addArtist", AdminAuthMiddleware::class);
Router::post("/admin/add-artist", AdminController::class, "addArtist", AdminAuthMiddleware::class);

// نمایش صفحه نظرات
Router::get("/admin/comments", AdminController::class, "comments", AdminAuthMiddleware::class);

// حذف نظر
Router::get("/admin/delete-comment/{id}", AdminController::class, "deleteComment", AdminAuthMiddleware::class);

// ----------------- Dispatch -----------------
Router::dispatch();
