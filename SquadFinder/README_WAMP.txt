SQUADFINDER - WAMP INSTALLATION

1. Make sure WAMP is running (the WAMP icon should be green).
2. Copy the entire SquadFinder folder into your WAMP www folder. Usually:
   C:\\wamp64\\www\\SquadFinder
3. Open phpMyAdmin, usually http://localhost/phpmyadmin
4. Choose the Import tab, select setup.sql from the SquadFinder folder, then click Import/Go.
   The SQL creates the gaming_squad_finder database and its tables.
5. Check db_connect.php. The default WAMP settings are:
   host: localhost
   username: root
   password: (blank)
   database: gaming_squad_finder
   If your MySQL root account has a password, enter it in db_connect.php.
6. Visit http://localhost/SquadFinder/test_connection.php
   You should see a successful database connection message.
7. Visit http://localhost/SquadFinder/ and register an account.
8. Log in, open Sessions, create a session, then test joining it with a second account.

FEATURES
- User registration and login with password hashing
- Persistent PHP login sessions and logout
- Game list stored in MySQL
- Create and browse gaming sessions
- Join and leave sessions
- CSRF tokens on state-changing forms
- Responsive dark/purple layout

IMPORTANT
- Delete test_connection.php after confirming your setup, or restrict access to it.
- This is a local development starter, not a fully hardened production deployment.
- Use HTTPS and secure server/database configuration before deploying publicly.
- Existing database data is not automatically migrated. Back up any old database before importing or replacing tables.
