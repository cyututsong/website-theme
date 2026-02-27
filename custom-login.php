<?php
if ( is_user_logged_in() ) {
    wp_redirect( admin_url() );
    exit;
}

if ( has_custom_logo() ) {
    $custom_logo_id = get_theme_mod('custom_logo');
    $logo_url = wp_get_attachment_url($custom_logo_id);
} else {
    echo get_template_directory_uri() . '/assets/images/default-logo.png';
}


$login_error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // ✅ Verify nonce first
    if (
        !isset($_POST['custom_login_nonce']) ||
        !wp_verify_nonce($_POST['custom_login_nonce'], 'custom_login_action')
    ) {
        wp_die('Security check failed.');
    }

    // ✅ Sanitize inputs
    $username = sanitize_user($_POST['username']);
    $password = $_POST['password'];

    // ✅ Prepare credentials
    $creds = array(
        'user_login'    => $username,
        'user_password' => $password,
        'remember'      => true
    );

    // ✅ Sign user in
    $user = wp_signon($creds, false);

    if (is_wp_error($user)) {
        // Always show custom generic message
        $login_error = 'Invalid email or password. <a href="' . wp_lostpassword_url() . '">Lost your password?</a>';
    } else {

        // Ensure user session is properly set
        wp_set_current_user($user->ID);
        wp_set_auth_cookie($user->ID);

        // ✅ Role-based redirect
        if (in_array('administrator', $user->roles)) {
            wp_safe_redirect(admin_url());
        } else {
            wp_safe_redirect(home_url('/members/'));
        }

        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <?php wp_head(); ?>
    <link rel="stylesheet" href="<?php echo get_stylesheet_directory_uri(); ?>/login-style.css">
</head>
<body class="custom-login">

<div class="login-wrapper">

    <div class="image-handler"></div>
    <div class="login-card">
        <img src="<?php echo $logo_url; ?>">
        <p>Welcome Back</p>
        <form method="post">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
              <?php wp_nonce_field('custom_login_action', 'custom_login_nonce'); ?>
            <button type="submit">Login</button>
        </form>

        <?php if (!empty($login_error)) : ?>
            <div class="error"><?php echo wp_kses_post($login_error); ?></div>
        <?php endif; ?>    
    </div>
</div>

<?php wp_footer(); ?>
</body>
</html>