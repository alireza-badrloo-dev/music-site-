<?php
namespace App\MiddleWare;

use App\Model\AdminModel;

class AdminAuthMiddleware {
    // بررسی می‌کنیم که آیا سشن ورود ادمین ست شده و خالی نیست
    public function Handle() {
        if (isset($_SESSION["MyAdminAuth"]) && !empty($_SESSION["MyAdminAuth"])) {
            $adminId = $_SESSION["MyAdminAuth"]["id"];
            $admin = AdminModel::getById($adminId);

            if (!$admin) {
                
                unset($_SESSION["MyAdminAuth"]);
                session_destroy();

                
                return redirect("/admin");
            }

            return true;
        } else {
            return redirect("/admin");
        }
    }
}
?>
