<?php
namespace App;
enum UserRole: string {
    case CLIENT = "client";
    case SOFTWARE_DEVELOPER = "software developer";
    case ADMIN = "admin";
}
