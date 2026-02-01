                                           Restaurant Menu & Ordering System
Server link

https://student.heraldcollege.edu.np/~np03cs4a240142/restaurant/

Github link 

https://github.com/Muzzes/FSD_Final_Coursework.git

A. Login Credentials

Admin Login:
Email: admin@example.com
Password: admin123

User login:
Email: user@gmail.com
Password: abbabba



B. Setup Instructions

a. Local Setup (XAMPP)

1. Install XAMPP

2. Start Apache & MySQL

3. Copy project to: htdocs/Folder.name

4. Create database: restaurant

5. Import the provided SQL file

6. Update config/db.php:

	$host = "localhost";
	$user = "root";
	$pass = "";
	$db   = "db_name";

7. Open browser:

	http://localhost/Folder.name/public/

b. Server Setup: 

1. Upload project:
	scp -r Folder.name Your.username@10.80.0.250:~/public_html/

2. Database config:

3. Edit config/db.php:
	$host = "localhost";
	$user = "YOUR_SERVER_USERNAME";
	$pass = "YOUR_SERVER_PASSWORD";
	$db   = "YOUR_SERVER_DATABASE";

4. Access site:
	https://student.heraldcollege.edu.np/~np03cs4a240142/restaurant/



C. Features Implemented:

  i. Authentication:

 - Login system

 - Logout system

 - Role-based access (Admin/User)

 ii. Flexible Ordering System

 - Dynamic Table Selection

 - Interactive Menu

 - Live Order Tracking

 - Order Management

iii. Kitchen & Operations Management

 - Instant Status Updates

 - Table Management

 - Menu Management

iv. Billing & Analytics

 - Streamlined Checkout

 - Order History & Search

 - Revenue Analytics

 - History Cleanup

v. UI & UX

 - Responsive layout

 - Modern CSS design

 - Navbar with active state

 - Clean dashboard cards



D. Known Issues

1. CSS not loading if baseUrl is wrong

    - Fix by setting: $baseUrl = "/~np03cs4a240142/restaurant";


2. Server is case-sensitive

   - CSS is different form css, Assets is different form assets

3. Real-Time Synchronization  

 - The Admin's "Live Kitchen" and the User's "My Orders" page do not update automatically when a change is made on the other side.

4. Concurrent Table Locking

  -The system does not currently prevent two different customers from choosing the same table number at the same time.

5. Session Expiry

  -If a user takes a long time to eat and their PHP session expires, they won't be able to "Finalize Checkout" because their session data (and CSRF token) will be lost.


