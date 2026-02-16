<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Car Booking Form</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .container {
            width: 100%;
            max-width: 600px;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
            overflow: hidden;
        }

        .header {
            background: linear-gradient(to right, #2575fc, #6a11cb);
            color: white;
            text-align: center;
            padding: 25px 0;
            position: relative;
        }

        .header h2 {
            font-size: 28px;
            font-weight: 600;
        }

        .header i {
            position: absolute;
            top: 25px;
            right: 25px;
            font-size: 24px;
        }

        .form-container {
            padding: 30px;
        }

        .form-group {
            margin-bottom: 20px;
            position: relative;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
            font-size: 14px;
        }

        input, select, textarea {
            width: 100%;
            padding: 15px;
            border: 2px solid #e1e5ee;
            border-radius: 10px;
            font-size: 16px;
            transition: all 0.3s ease;
            background-color: #f8f9fa;
        }

        input:focus, select:focus, textarea:focus {
            border-color: #2575fc;
            outline: none;
            box-shadow: 0 0 0 3px rgba(37, 117, 252, 0.2);
            background-color: white;
        }

        input::placeholder {
            color: #aaa;
        }

        .icon-input {
            position: relative;
        }

        .icon-input i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #6a11cb;
            font-size: 18px;
        }

        .icon-input input {
            padding-left: 45px;
        }

        .btn {
            background: linear-gradient(to right, #2575fc, #6a11cb);
            color: white;
            padding: 16px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-size: 18px;
            font-weight: 600;
            width: 100%;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(37, 117, 252, 0.3);
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(37, 117, 252, 0.4);
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .container {
                border-radius: 15px;
            }
            
            .form-container {
                padding: 20px;
            }
            
            input, select, textarea {
                padding: 12px;
            }
        }

        @media (max-width: 480px) {
            .header h2 {
                font-size: 24px;
            }
            
            .header {
                padding: 20px 0;
            }
            
            .btn {
                padding: 14px;
                font-size: 16px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Book Your Car</h2>
            <i class="fas fa-car"></i>
        </div>
        
        <div class="form-container">
            <form action="submit_form.php" method="POST">
                <div class="form-group icon-input">
                    <i class="fas fa-user"></i>
                    <input type="text" id="name" name="name" placeholder="Full Name" required>
                </div>
                
                <div class="form-group icon-input">
                    <i class="fas fa-envelope"></i>
                    <input type="email" id="email" name="email" placeholder="Email Address" required>
                </div>
                
                <div class="form-group icon-input">
                    <i class="fas fa-phone"></i>
                    <input type="tel" id="phone" name="phone" placeholder="Phone Number" required>
                </div>
                
                <div class="form-group">
    <label for="scity">Starting City</label>
    <select id="scity" name="scity" required>
        <option value="" disabled selected>Select Starting City</option>
        <option value="Mumbai">Mumbai</option>
        <option value="Delhi">Delhi</option>
        <option value="Bangalore">Bangalore</option>
        <option value="Hyderabad">Hyderabad</option>
        <option value="Ahmedabad">Ahmedabad</option>
        <option value="Chennai">Chennai</option>
        <option value="Kolkata">Kolkata</option>
        <option value="Surat">Surat</option>
        <option value="Pune">Pune</option>
        <option value="Jaipur">Jaipur</option>
        <option value="Lucknow">Lucknow</option>
        <option value="Kanpur">Kanpur</option>
        <option value="Nagpur">Nagpur</option>
        <option value="Indore">Indore</option>
        <option value="Thane">Thane</option>
        <option value="Bhopal">Bhopal</option>
        <option value="Visakhapatnam">Visakhapatnam</option>
        <option value="Pimpri-Chinchwad">Pimpri-Chinchwad</option>
        <option value="Patna">Patna</option>
        <option value="Vadodara">Vadodara</option>
        <option value="Ghaziabad">Ghaziabad</option>
        <option value="Ludhiana">Ludhiana</option>
        <option value="Agra">Agra</option>
        <option value="Nashik">Nashik</option>
        <option value="Faridabad">Faridabad</option>
    </select>
</div>

<div class="form-group">
    <label for="ecity">Destination City</label>
    <select id="ecity" name="ecity" required>
        <option value="" disabled selected>Select Destination City</option>
        <option value="Mumbai">Mumbai</option>
        <option value="Delhi">Delhi</option>
        <option value="Bangalore">Bangalore</option>
        <option value="Hyderabad">Hyderabad</option>
        <option value="Ahmedabad">Ahmedabad</option>
        <option value="Chennai">Chennai</option>
        <option value="Kolkata">Kolkata</option>
        <option value="Surat">Surat</option>
        <option value="Pune">Pune</option>
        <option value="Jaipur">Jaipur</option>
        <option value="Lucknow">Lucknow</option>
        <option value="Kanpur">Kanpur</option>
        <option value="Nagpur">Nagpur</option>
        <option value="Indore">Indore</option>
        <option value="Thane">Thane</option>
        <option value="Bhopal">Bhopal</option>
        <option value="Visakhapatnam">Visakhapatnam</option>
        <option value="Pimpri-Chinchwad">Pimpri-Chinchwad</option>
        <option value="Patna">Patna</option>
        <option value="Vadodara">Vadodara</option>
        <option value="Ghaziabad">Ghaziabad</option>
        <option value="Ludhiana">Ludhiana</option>
        <option value="Agra">Agra</option>
        <option value="Nashik">Nashik</option>
        <option value="Faridabad">Faridabad</option>
    </select>
</div>

                
                <div class="form-group">
                    <label for="car_name">Select Your Car</label>
                    <select id="car_name" name="car_name" required>
                        <option value="" disabled selected>Choose your vehicle</option>
                        <option value="Toyota Camry">Toyota Camry</option>
                        <option value="Honda Accord">Honda Accord</option>
                        <option value="Ford Mustang">Ford Mustang</option>
                        <option value="Tesla Model 3">Tesla Model 3</option>
                        <option value="BMW 3 Series">BMW 3 Series</option>
                        <option value="Mercedes C-Class">Mercedes C-Class</option>
                        <option value="Audi A4">Audi A4</option>
                        <option value="Hyundai Sonata">Hyundai Sonata</option>
                        <option value="Kia K5">Kia K5</option>
                        <option value="Nissan Altima">Nissan Altima</option>
                        <option value="Subaru Outback">Subaru Outback</option>
                        <option value="Jeep Wrangler">Jeep Wrangler</option>
                        <option value="Toyota RAV4">Toyota RAV4</option>
                        <option value="Honda CR-V">Honda CR-V</option>
                        <option value="Ford Explorer">Ford Explorer</option>
                        <option value="Chevrolet Tahoe">Chevrolet Tahoe</option>
                        <option value="Lexus RX">Lexus RX</option>
                        <option value="Volkswagen Jetta">Volkswagen Jetta</option>
                        <option value="Mazda CX-5">Mazda CX-5</option>
                        <option value="Porsche 911">Porsche 911</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="message">Special Requests</label>
                    <textarea id="message" name="message" rows="3" placeholder="Any special requirements?"></textarea>
                </div>
                
                <button type="submit" class="btn">
                    <i class="fas fa-calendar-check"></i> Confirm Booking
                </button>
            </form>
        </div>
    </div>
</body>
</html>
