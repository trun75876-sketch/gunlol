PERSONAL PROFILE WEBSITE
========================

Files:
- index.php   Main page and editable profile/social link settings
- style.css   Responsive design and visual styling
- script.js   Theme toggle and copy-link interaction
- views.txt   Simple session-based visit counter storage

CUSTOMIZE:
Open index.php and edit the $profile array:
  name, tagline, location, bio, avatar

Edit the $links array to add your own social profile URLs.
Change colors in style.css using the CSS variables near the top.

RUN LOCALLY:
1. Install PHP 8+.
2. Open a terminal in this folder.
3. Run: php -S localhost:8000
4. Visit: http://localhost:8000

HOSTING:
Upload all files to a PHP-enabled hosting account. Ensure the folder is writable
so PHP can update views.txt. For a public production site, use a database-backed
counter and keep writable data outside the public web root where possible.

This is an original starter template inspired by the general personal-profile
layout of the reference, not a copy of its branding or source code.
