<?php
/*
Plugin Name: Simple Contact Form
Description: A simple contact form plugin for WordPress.
Version: 1.0
Author: Oleksii Ivanyshyn
*/

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

// Activation hook to create the database table
register_activation_hook(__FILE__, 'scf_create_table');

function scf_create_table() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'scf_contacts';
    $charset_collate = $wpdb->get_charset_collate();

    $sql = "CREATE TABLE $table_name (
        id mediumint(9) NOT NULL AUTO_INCREMENT,
        name tinytext NOT NULL,
        email varchar(100) NOT NULL,
        message text NOT NULL,
        time datetime DEFAULT CURRENT_TIMESTAMP NOT NULL,
        PRIMARY KEY  (id)
    ) $charset_collate;";

    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    dbDelta($sql);
}

// Enqueue Bootstrap CSS
add_action('wp_enqueue_scripts', 'scf_enqueue_bootstrap');

function scf_enqueue_bootstrap() {
    wp_enqueue_style('bootstrap-css', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css');
}

// Shortcode to display the contact form
add_shortcode('simple_contact_form', 'scf_display_form');

function scf_display_form() {
    if (isset($_GET['scf_form_submitted']) && $_GET['scf_form_submitted'] == 'true') {
        echo '<div class="alert alert-success">Thank you for your message. We will respond as soon as possible.</div>';
    }

    ob_start();
    ?>
    <form action="" method="post" class="pe-5">
        <div class="mb-3">
            <label for="scf_name" class="form-label">Name</label>
            <input type="text" name="scf_name" id="scf_name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="scf_email" class="form-label">Email</label>
            <input type="email" name="scf_email" id="scf_email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="scf_message" class="form-label">Message</label>
            <textarea name="scf_message" id="scf_message" class="form-control" rows="4" required></textarea>
        </div>
        <div class="mb-3">
            <input type="submit" name="scf_submit" class="btn btn-primary" value="Submit">
        </div>
    </form>
    <?php
    return ob_get_clean();
}

// Handle form submission
add_action('init', 'scf_handle_form_submission');

function scf_handle_form_submission() {
    if (isset($_POST['scf_submit'])) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'scf_contacts';

        $name = sanitize_text_field($_POST['scf_name']);
        $email = sanitize_email($_POST['scf_email']);
        $message = sanitize_textarea_field($_POST['scf_message']);

        $wpdb->insert(
            $table_name,
            [
                'name' => $name,
                'email' => $email,
                'message' => $message,
            ]
        );

        // Redirect to avoid resubmission
        wp_redirect(add_query_arg('scf_form_submitted', 'true', wp_get_referer()));
        exit;
    }
}

// Add admin menu
add_action('admin_menu', 'scf_admin_menu');

function scf_admin_menu() {
    add_menu_page('Simple Contact Form Entries', 'Simple Contact Form', 'manage_options', 'scf-entries', 'scf_display_entries');
    add_submenu_page(null, 'Reply to Message', 'Reply', 'manage_options', 'scf-reply', 'scf_reply_to_message');
}

function scf_display_entries() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'scf_contacts';

    // Handle deletion
    if (isset($_GET['delete_id'])) {
        $delete_id = intval($_GET['delete_id']);
        $wpdb->delete($table_name, ['id' => $delete_id]);
        echo '<div class="updated"><p>Entry deleted successfully!</p></div>';
    }

    $results = $wpdb->get_results("SELECT * FROM $table_name");

    echo '<div class="wrap"><h2>Simple Contact Form Entries</h2>';
    echo '<table class="widefat fixed" cellspacing="0">
        <thead>
            <tr>
                <th class="manage-column column-columnname" scope="col">ID</th>
                <th class="manage-column column-columnname" scope="col">Name</th>
                <th class="manage-column column-columnname" scope="col">Email</th>
                <th class="manage-column column-columnname" scope="col">Message</th>
                <th class="manage-column column-columnname" scope="col">Time</th>
                <th class="manage-column column-columnname" scope="col">Actions</th>
            </tr>
        </thead>
        <tbody>';

    foreach ($results as $row) {
        echo '<tr>';
        echo '<td>' . $row->id . '</td>';
        echo '<td>' . $row->name . '</td>';
        echo '<td>' . $row->email . '</td>';
        echo '<td>' . $row->message . '</td>';
        echo '<td>' . $row->time . '</td>';
        echo '<td>
                <a href="' . admin_url('admin.php?page=scf-reply&id=' . $row->id) . '" class="button">Reply</a>
                <a href="' . admin_url('admin.php?page=scf-entries&delete_id=' . $row->id) . '" class="button delete-button" onclick="return confirm(\'Are you sure you want to delete this entry?\');">Delete</a>
              </td>';
        echo '</tr>';
    }

    echo '</tbody></table></div>';
}

function scf_reply_to_message() {
    if (!isset($_GET['id'])) {
        return;
    }

    global $wpdb;
    $table_name = $wpdb->prefix . 'scf_contacts';
    $id = intval($_GET['id']);
    $message = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table_name WHERE id = %d", $id));

    if (!$message) {
        echo '<div class="wrap"><h2>Message not found</h2></div>';
        return;
    }

    if (isset($_POST['scf_reply_submit'])) {
        $reply_message = sanitize_textarea_field($_POST['scf_reply_message']);
        $headers = array('Content-Type: text/html; charset=UTF-8', 'From: Indie Game Dev News <your-email@example.com>');
        $subject = 'Reply to your message';

        if (wp_mail($message->email, $subject, $reply_message, $headers)) {
            echo '<div class="updated"><p>Reply sent successfully!</p></div>';
        } else {
            echo '<div class="error"><p>Failed to send reply.</p></div>';
        }
    }

    echo '<div class="wrap"><h2>Reply to Message</h2>';
    echo '<form method="post">';
    echo '<p><strong>Name:</strong> ' . esc_html($message->name) . '</p>';
    echo '<p><strong>Email:</strong> ' . esc_html($message->email) . '</p>';
    echo '<p><strong>Message:</strong> ' . esc_html($message->message) . '</p>';
    echo '<p><label for="scf_reply_message">Your Reply</label></p>';
    echo '<p><textarea name="scf_reply_message" id="scf_reply_message" class="large-text" rows="10" required></textarea></p>';
    echo '<p><input type="submit" name="scf_reply_submit" class="button button-primary" value="Send Reply"></p>';
    echo '</form>';
    echo '<a href="' . admin_url('admin.php?page=scf-entries') . '" class="button">Go Back</a>';
    echo '</div>';
}
