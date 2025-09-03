<?php
$username = "jiem_maki";
$role = "member";
$isActive = true;
$isPremium = true;
$lastLoginDaysAgo = 1;

$welcomeMessage = ($role === "administrator") 
    ? "Welcome, Administrator $username!" 
    : "Welcome, $username!";
echo $welcomeMessage . "";

$loginMessage = ($lastLoginDaysAgo <= 1) 
    ? "You logged in recently." 
    : "Your last login was $lastLoginDaysAgo days ago.";
echo $loginMessage . "";


if (!$isActive) {
    echo "Yur account is inactive. Please contact support.";
} else {
    
    if ($role === "administrator") {
        echo "access to all features: User Management, Content Moderation, System Settings.";
    } elseif ($role === "moderator") {
        echo "access to Forum Posts, Comments Moderation, and Profile Editor.";
        
        if ($isPremium) {
            echo "premium content library unlocked!";
        }
    } elseif ($role === "member") {
        echo "access to Forum Posts and Profile Editor.";
       
        if ($isPremium) {
            echo "premium content library unlocked!";
        }
    } else {
        echo "limited access as a guest. Please register for full access.";
    }
}

echo "";

$notificationPreference = "email";

switch ($notificationPreference) {
    case "email":
        echo "email notifications are enabled.";
        break;
    case "sms":
        echo "SMS notifications are enabled.";
        break;
    case "both":
        echo "Email and SMS notifications are enabled.";
        break;
    case "none":
        echo "Notifications are disabled.";
        break;
    default:
        echo "Unknown notification preference. Please update your settings.";
}
?>