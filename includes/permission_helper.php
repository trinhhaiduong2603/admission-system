<?php

class PermissionHelper {
    /**
     * Kiểm tra xem người dùng có quyền cụ thể hay không
     * @param string $permission Tên quyền cần kiểm tra
     * @return bool
     */
    public static function hasPermission($permission) {
        return isset($_SESSION['permissions'][$permission]) && $_SESSION['permissions'][$permission] === true;
    }

    /**
     * Kiểm tra xem người dùng có phải là admin không
     * @return bool
     */
    public static function isAdmin() {
        return isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'admin';
    }

    /**
     * Kiểm tra xem người dùng có phải là nhân viên không
     * @return bool
     */
    public static function isStaff() {
        return isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'staff';
    }

    /**
     * Yêu cầu quyền truy cập cụ thể, nếu không có quyền sẽ chuyển hướng về trang chủ
     * @param string $permission Tên quyền cần kiểm tra
     * @param string $redirectUrl (optional) URL chuyển hướng khi không có quyền
     */
    public static function requirePermission($permission, $redirectUrl = 'index.php') {
        if (!self::hasPermission($permission)) {
            $_SESSION['error_message'] = 'Bạn không có quyền truy cập chức năng này.';
            header('Location: ' . $redirectUrl);
            exit;
        }
    }

    /**
     * Kiểm tra nhiều quyền cùng lúc (AND logic)
     * @param array $permissions Mảng các quyền cần kiểm tra
     * @return bool
     */
    public static function hasAllPermissions($permissions) {
        foreach ($permissions as $permission) {
            if (!self::hasPermission($permission)) {
                return false;
            }
        }
        return true;
    }

    /**
     * Kiểm tra xem có ít nhất một trong các quyền (OR logic)
     * @param array $permissions Mảng các quyền cần kiểm tra
     * @return bool
     */
    public static function hasAnyPermission($permissions) {
        foreach ($permissions as $permission) {
            if (self::hasPermission($permission)) {
                return true;
            }
        }
        return false;
    }
}