<?php

namespace App\MiddleWare;

class AdminAuthMiddleware{
    public function Handle(){
        if (isset($_SESSION["MyAdminAuth"]) AND !empty($_SESSION["MyAdminAuth"])) {
            return true;
        }else{
            return redirect("/admin");
        }
    }
}