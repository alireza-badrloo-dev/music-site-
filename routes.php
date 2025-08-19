<?php
use App\Controller\HomeController;
use Core\Router;

// صفحه اصلی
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

// **مسیر جستجو**
Router::get("/search", HomeController::class, "search");

// Dispatch کردن مسیر‌ها
Router::dispatch();
?>
