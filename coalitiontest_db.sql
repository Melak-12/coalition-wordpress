# Placeholder - Replace after WordPress installation
#
# After completing the WordPress install and setup-wordpress.php script,
# export your database with one of these methods:
#
# WP-CLI:
#   wp db export coalitiontest_db.sql
#
# phpMyAdmin:
#   Select coalitiontest_db → Export → SQL → Save as coalitiontest_db.sql
#
# Place the exported file in this directory (WordPress root) before zipping.
#
# Expected contents after export:
# - wp_* tables with coalitiontest user
# - coalitiontheme active
# - Homepage page with homepage.php template
# - Contact Form 7 form
# - Theme settings in wp_options (coalitiontheme_settings)
# - Primary menu assigned
