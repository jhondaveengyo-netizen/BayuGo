BAYUGO - XAMPP SETUP
1. Install XAMPP; start Apache and MySQL in the XAMPP Control Panel.
2. Copy this folder to C:\xampp\htdocs\bayugo
3. Open http://localhost/phpmyadmin > Import > choose database.sql > Go.
4. Open http://localhost/bayugo/install.php once (creates FICTIONAL demo accounts), then DELETE install.php.
5. Open http://localhost/bayugo/
Demo logins (password Demo12345): admin@bayugo.test, passenger@bayugo.test, driver@bayugo.test
Edit DB credentials in inc.php if your MySQL root has a password.
NOTES: fare rates and the demo landmark/route are FICTIONAL placeholders - set real values in Admin.
The barangay list is PARTIAL (27) - verify against the official list and add the rest in Admin.
No GPS or live tracking is implemented. Driver documents are entered as text, not file uploads.
