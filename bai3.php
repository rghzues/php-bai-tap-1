<?php
    $name = "Nguyễn Huy Hoàng";
    $age = 25;
    $phone = "0986421127";
    $email = "luongitvnsoft@gmail.com";
    $gender = 1; // 0 = Nữ, 1 = Nam
    $address = "Số 7 - Mỹ Đình - Cầu Giấy - Hà Nội";
    $avatar = "";
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Bài 3</title>
</head>
<body>
<form method="post" enctype="multipart/form-data">
    <table border="1" cellpadding="10">
        <tr>
            <td>Name</td>
            <td><input type="text" value="<?php echo $name; ?>"></td>
        </tr>
        <tr>
            <td>Age</td>
            <td><input type="text" value="<?php echo $age; ?>"></td>
        </tr>
        <tr>
            <td>Phone</td>
            <td><input type="text" value="<?php echo $phone; ?>"></td>
        </tr>
        <tr>
            <td>Email</td>
            <td><input type="text" value="<?php echo $email; ?>"></td>
        </tr>
        <tr>
            <td>Address</td>
            <td><input type="text" value="<?php echo $address; ?>"></td>
        </tr>
        <tr>
            <td>Gender</td>
            <td>
                <input type="radio" name="gender" value="1" <?php if($gender == 1) echo "checked"; ?>> Nam
                <input type="radio" name="gender" value="0" <?php if($gender == 0) echo "checked"; ?>> Nữ
            </td>
        </tr>
        <tr>
            <td>Avatar</td>
            <td>
                <img src="avatar.png" width="80"><br>
                <input type="file" name="avatar">
            </td>
        </tr>
        <tr>
            <td colspan="2" align="center">
                <input type="submit" value="Update">
            </td>
        </tr>
    </table>
</form>
</body>
</html>