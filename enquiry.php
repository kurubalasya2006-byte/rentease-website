
<?php
$errors = [];
$submitted = false;

$name = $email = $phone = "";
$location = $property = $budget = "";
$movein = $duration = $message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Collect and sanitize form inputs
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $location = trim($_POST["location"] ?? "");
    $property = trim($_POST["property"] ?? "");
    $budget = trim($_POST["budget"] ?? "");
    $movein = trim($_POST["movein"] ?? "");
    $duration = trim($_POST["duration"] ?? "");
    $message = trim($_POST["message"] ?? "");

    // Server-side validation
    if ($name === "") {
        $errors[] = "Please enter your full name.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }

    if (!preg_match('/^(\+91[\s-]?)?[6-9][0-9]{9}$/', $phone)) {
        $errors[] = "Please enter a valid Indian mobile number.";
    }

    if ($location === "") {
        $errors[] = "Please select your preferred location.";
    }

    if ($property === "") {
        $errors[] = "Please select a property type.";
    }

    if (!is_numeric($budget) || $budget <= 0) {
        $errors[] = "Please enter a valid monthly budget.";
    }

    if ($movein === "") {
        $errors[] = "Please select your expected move-in date.";
    } elseif (strtotime($movein) === false) {
        $errors[] = "Please enter a valid move-in date.";
    }

    if ($duration === "") {
        $errors[] = "Please select your rental duration.";
    }

    if (empty($errors)) {
        $submitted = true;
    }
}

// Safely display submitted values
function safe($value) {
    return htmlspecialchars($value, ENT_QUOTES, "UTF-8");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>RentEase | Property Enquiry</title>

    <link rel="stylesheet" href="css/style.css">

    <style>
        body {
            background: #fff9f1;
            color: #24233f;
            font-family: 'DM Sans', Arial, sans-serif;
        }

        .enquiry-wrapper {
            max-width: 900px;
            margin: 55px auto;
            padding: 20px;
        }

        .enquiry-card {
            background: white;
            padding: 40px;
            border-radius: 24px;
            box-shadow: 0 10px 40px rgba(40, 35, 70, 0.08);
        }

        .enquiry-heading {
            text-align: center;
            margin-bottom: 30px;
        }

        .enquiry-heading span {
            color: #ed779b;
            font-weight: bold;
            letter-spacing: 2px;
        }

        .enquiry-heading h1 {
            font-family: 'Playfair Display', Georgia, serif;
            font-size: 38px;
            margin: 12px 0;
        }

        .enquiry-heading h1 span {
            color: #ed779b;
            letter-spacing: 0;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group.full {
            grid-column: 1 / -1;
        }

        .form-group label {
            display: block;
            margin-bottom: 9px;
            font-weight: 600;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 14px;
            border: 1px solid #e8e4e9;
            border-radius: 11px;
            font-size: 15px;
            background: #fffdfb;
            color: #24233f;
            box-sizing: border-box;
            font-family: inherit;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #ed779b;
            box-shadow: 0 0 0 3px rgba(237,119,155,0.12);
        }

        .form-group textarea {
            resize: vertical;
            min-height: 110px;
        }

        .submit-btn {
            width: 100%;
            padding: 16px;
            border: none;
            border-radius: 30px;
            background: #24233f;
            color: white;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        .submit-btn:hover {
            background: #ed779b;
            transform: translateY(-2px);
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 22px;
            color: #ed779b;
            text-decoration: none;
            font-weight: bold;
        }

        .error-box {
            background: #fff0f0;
            color: #b42318;
            border-radius: 12px;
            padding: 15px 20px;
            margin-bottom: 22px;
        }

        .error-box li {
            margin: 5px 0;
        }

        .success-card {
            max-width: 650px;
            margin: 80px auto;
            background: white;
            padding: 45px;
            border-radius: 24px;
            text-align: center;
            box-shadow: 0 10px 40px rgba(40,35,70,0.08);
        }

        .success-icon {
            font-size: 60px;
        }

        .success-card h1 {
            font-family: 'Playfair Display', Georgia, serif;
            color: #24233f;
        }

        .success-card h1 span {
            color: #ed779b;
        }

        .details {
            background: #fff7f5;
            padding: 20px;
            border-radius: 15px;
            text-align: left;
            margin: 25px 0;
            line-height: 2;
            overflow-wrap: anywhere;
        }

        .home-btn {
            display: inline-block;
            background: #24233f;
            color: white;
            padding: 14px 28px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: bold;
        }

        @media(max-width: 650px) {
            .form-grid {
                grid-template-columns: 1fr;
            }

            .form-group.full {
                grid-column: auto;
            }

            .enquiry-card {
                padding: 23px;
            }

            .enquiry-heading h1 {
                font-size: 29px;
            }
        }
    </style>
</head>

<body>

<header class="navbar">
    <a href="index.html" class="logo">🏡 Rent<span>Ease</span></a>

    <nav>
        <a href="index.html">Home</a>
        <a href="properties.html">Properties</a>
        <a href="about.html">About Us</a>
        <a href="contact.html">Contact</a>
    </nav>

    <a href="properties.html" class="nav-btn">Find a Home ↗</a>
</header>

<?php if ($submitted): ?>

    <!-- Success page -->

    <section class="success-card">
        <div class="success-icon">🎉</div>

        <h1>Enquiry Submitted <span>Successfully!</span></h1>

        <p>Thank you, <?php echo safe($name); ?>!</p>

        <p>Your property enquiry has been received.
           Here are the details you submitted:</p>

        <div class="details">
            <strong>Name:</strong> <?php echo safe($name); ?><br>
            <strong>Email:</strong> <?php echo safe($email); ?><br>
            <strong>Phone:</strong> <?php echo safe($phone); ?><br>
            <strong>Location:</strong> <?php echo safe($location); ?><br>
            <strong>Property Type:</strong> <?php echo safe($property); ?><br>
            <strong>Monthly Budget:</strong> ₹<?php echo safe($budget); ?><br>
            <strong>Move-in Date:</strong> <?php echo safe($movein); ?><br>
            <strong>Rental Duration:</strong> <?php echo safe($duration); ?><br>
            <strong>Additional Message:</strong>
            <?php echo nl2br(safe($message !== "" ? $message : "Not provided")); ?>
        </div>

        <a href="index.html" class="home-btn">Back to Home →</a>
    </section>

<?php else: ?>

    <!-- Property enquiry form -->

    <div class="enquiry-wrapper">

        <div class="enquiry-card">

            <div class="enquiry-heading">
                <span>💗 LET'S FIND YOUR HOME</span>

                <h1>Property <span>Enquiry</span> Form</h1>

                <p>Tell us what you're looking for.
                   We'll help you find your happy place!</p>
            </div>

            <?php if (!empty($errors)): ?>
                <div class="error-box">
                    <strong>Please correct the following errors:</strong>
                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo safe($error); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form id="enquiryForm" method="POST" action="enquiry.php">

                <div class="form-grid">

                    <div class="form-group">
                        <label for="name">Full Name *</label>
                        <input type="text" id="name" name="name"
                               placeholder="Enter your full name"
                               value="<?php echo safe($name); ?>"
                               required>
                    </div>

                    <div class="form-group">
                        <label for="email">Email Address *</label>
                        <input type="email" id="email" name="email"
                               placeholder="example@gmail.com"
                               value="<?php echo safe($email); ?>"
                               required>
                    </div>

                    <div class="form-group">
                        <label for="phone">Mobile Number *</label>
                        <input type="tel" id="phone" name="phone"
                               placeholder="Enter 10-digit mobile number"
                               pattern="(\+91[\s-]?)?[6-9][0-9]{9}"
                               value="<?php echo safe($phone); ?>"
                               required>
                    </div>

                    <div class="form-group">
                        <label for="location">Preferred Location *</label>
                        <select id="location" name="location" required>
                            <option value="">Select Location</option>
                            <?php foreach (["Bangalore", "Hyderabad", "Chennai", "Mysore"] as $place): ?>
                                <option value="<?php echo safe($place); ?>"
                                    <?php echo $location === $place ? "selected" : ""; ?>>
                                    <?php echo safe($place); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="property">Property Type *</label>
                        <select id="property" name="property" required>
                            <option value="">Select Property Type</option>
                            <?php foreach (["Apartment", "Villa", "Independent House"] as $type): ?>
                                <option value="<?php echo safe($type); ?>"
                                    <?php echo $property === $type ? "selected" : ""; ?>>
                                    <?php echo safe($type); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="budget">Monthly Budget (₹) *</label>
                        <input type="number" id="budget" name="budget"
                               min="1" placeholder="Example: 20000"
                               value="<?php echo safe($budget); ?>"
                               required>
                    </div>

                    <div class="form-group">
                        <label for="movein">Expected Move-in Date *</label>
                        <input type="date" id="movein" name="movein"
                               min="<?php echo date('Y-m-d'); ?>"
                               value="<?php echo safe($movein); ?>"
                               required>
                    </div>

                    <div class="form-group">
                        <label for="duration">Rental Duration *</label>
                        <select id="duration" name="duration" required>
                            <option value="">Select Duration</option>
                            <?php foreach (["6 Months", "11 Months", "1 Year", "More than 1 Year"] as $period): ?>
                                <option value="<?php echo safe($period); ?>"
                                    <?php echo $duration === $period ? "selected" : ""; ?>>
                                    <?php echo safe($period); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group full">
                        <label for="message">Additional Requirements</label>
                        <textarea id="message" name="message"
                                  placeholder="Tell us about your preferences..."><?php echo safe($message); ?></textarea>
                    </div>

                </div>

                <button type="submit" class="submit-btn">
                    Submit Property Enquiry 💗
                </button>

            </form>

            <a href="index.html" class="back-link">← Back to Home</a>

        </div>
    </div>

<?php endif; ?>

<script>
    // Client-side JavaScript validation
    document.getElementById("enquiryForm")?.addEventListener("submit", function(event) {

        const phone = document.getElementById("phone").value.trim();
        const phonePattern = /^(\+91[\s-]?)?[6-9][0-9]{9}$/;

        if (!phonePattern.test(phone)) {
            alert("Please enter a valid Indian mobile number.");
            event.preventDefault();
            return;
        }

        const budget = Number(document.getElementById("budget").value);

        if (!Number.isFinite(budget) || budget <= 0) {
            alert("Please enter a valid monthly budget.");
            event.preventDefault();
            return;
        }

        const movein = document.getElementById("movein").value;

        if (movein && movein < new Date().toISOString().slice(0, 10)) {
            alert("Please select today or a future move-in date.");
            event.preventDefault();
        }
    });
</script>

</body>
</html>
