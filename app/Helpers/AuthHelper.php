<?php
namespace App\Helpers;

function getUserRoleFromToken($token) {
    // Implement your logic to decode the token and extract the user role
    // For demonstration, let's assume the token is a simple string like 'role:admin' or 'role:user'
    if ($token === 'role:admin') {
        return 'admin';
    } elseif ($token === 'role:user') {
        return 'user';
    }
    return null; // Invalid token or role not found
}