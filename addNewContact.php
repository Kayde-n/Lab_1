<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Contact</title>
    <style>
        input[type="text"], input[type="tel"], input[type="email"], textarea, select, input[type="date"]{
            width: 100%;
            padding: 15px;
            margin-top: 5px;
            margin-bottom:22px;
            display: inline-block;
            font-size: 15pt;

        }
        input[type="text"]:valid, input[type="tel"]:valid, input[type="email"]:valid, textarea:valid, select:valid, input[type="date"]:valid{
            font-color: #7eb77f;

        }
        input[type="text"]:invalid, input[type="tel"]:invalid, input[type="email"]:invalid, textarea:invalid, select:invalid, input[type="date"]:invalid{
            font-color: #ed7b84;
        }
        .button-container{
            display: flex;
            gap: 10px;

        }
        .button-container button{
            button-color: #959595;
            border-property: none;
            text-color: white;
            padding: 15px 32px;
            text-align: center;
            display: inline-block;
            font-size: 16px;
            transition: background-color 0.3s ease;
            border-radius: 5px;

        }
        .button-container button:hover{
            background-color: #b3b3b3;

        }
        #container{
            width:700px;
            margin:0;
            border:3px solid black;
            padding:10px 20px;
        }
        *{
            box-sizing: border-box;
        }
    </style>
</head>
<body>
    <div id="container">
    <h1>My Address Book </h1>
    <h2>Add New Contact</h2>
    
       <form method="post" action="#">
        <label>Name</label>
        <br><input type="text" name = "contact_name" required><br>
        <label>Phone Number</label>
        <br><input type="tel" name = "contact_phone" required><br>
        <label>Email Address</label>
        <br><input type="email" name="contact_email" required><br>
        <label>Home Address</label><br>
        <textarea name="contact_address" required>


        </textarea><br>
        <input type="radio" name = "contact_gender" required>Male
        <input type="radio" name = "contact_gender" required>Female <br> 
        <br>
        <label>Relationship</label><br>
        <select name="contact_relationship" required>
            <option value="">Please Select</option>
            <option value="Family">Family</option>
            <option value="Friend">Friend</option>
            <option value="Colleague">Colleague</option>
            <option value="Other">Other</option>
        </select>
        <br>
        <label>Date of Birth</label>
        <br><input type="date" name="contact_dob" required>
        <br>
        <div class = "button-container">
            <button type="submit" name="save_button">save</button>
            <button type="reset" name="reset_button">reset</button>
        
        </div>
    </form> 

    </div>
    
    
</body>
</html>