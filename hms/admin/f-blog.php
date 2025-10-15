<?php
session_start();
error_reporting(0);
include('include/config.php');
if(strlen($_SESSION['id'])==0) { header('location:logout.php'); } else {

// Image Upload Path
$image_path = "assets/images/";

// Add / Update Blog
if (isset($_POST['submit'])) {
  $title = $_POST['title'];
  $description = $con->real_escape_string($_POST['description']);
  $doctor_id = $_POST['doctor_id'];

  $image_name = '';
  if (!empty($_FILES['image']['name'])) {
    $image_name = time() . '_' . basename($_FILES['image']['name']);
    move_uploaded_file($_FILES['image']['tmp_name'], $image_path . $image_name);
  }

  if (!empty($_POST['blog_id'])) {
    // Update
    $blog_id = $_POST['blog_id'];

    // If new image uploaded
    if ($image_name != '') {
      $query = mysqli_query($con, "UPDATE blogs SET title='$title', description='$description', image='$image_name', doctor_id='$doctor_id' WHERE id='$blog_id'");
    } else {
      $query = mysqli_query($con, "UPDATE blogs SET title='$title', description='$description', doctor_id='$doctor_id' WHERE id='$blog_id'");
    }

    if ($query) echo "<script>alert('Blog updated successfully');</script>";
  } else {
    // Insert
    $query = mysqli_query($con, "INSERT INTO blogs(title, image, description, doctor_id) VALUES ('$title','$image_name','$description','$doctor_id')");
    if ($query) echo "<script>alert('Blog added successfully');</script>";
  }
}

// Delete Blog
if (isset($_GET['del'])) {
  $id = intval($_GET['del']);
  mysqli_query($con, "DELETE FROM blogs WHERE id='$id'");
  echo "<script>alert('Blog deleted');</script>";
}
?>

<!DOCTYPE html>
<html lang="en">
	<head>
		<title>Admin | About Us </title>
		
		<link href="http://fonts.googleapis.com/css?family=Lato:300,400,400italic,600,700|Raleway:300,400,500,600,700|Crete+Round:400italic" rel="stylesheet" type="text/css" />
		<link rel="stylesheet" href="vendor/bootstrap/css/bootstrap.min.css">
		<link rel="stylesheet" href="vendor/fontawesome/css/font-awesome.min.css">
		<link rel="stylesheet" href="vendor/themify-icons/themify-icons.min.css">
		<link href="vendor/animate.css/animate.min.css" rel="stylesheet" media="screen">
		<link href="vendor/perfect-scrollbar/perfect-scrollbar.min.css" rel="stylesheet" media="screen">
		<link href="vendor/switchery/switchery.min.css" rel="stylesheet" media="screen">
		<link href="vendor/bootstrap-touchspin/jquery.bootstrap-touchspin.min.css" rel="stylesheet" media="screen">
		<link href="vendor/select2/select2.min.css" rel="stylesheet" media="screen">
		<link href="vendor/bootstrap-datepicker/bootstrap-datepicker3.standalone.min.css" rel="stylesheet" media="screen">
		<link href="vendor/bootstrap-timepicker/bootstrap-timepicker.min.css" rel="stylesheet" media="screen">
		<link rel="stylesheet" href="assets/css/style2.css">
		<link rel="stylesheet" href="assets/css/plugins.css">
		<link rel="stylesheet" href="assets/css/themes/theme-1.css" id="skin_color" />
		  <script src="http://js.nicedit.com/nicEdit-latest.js" type="text/javascript"></script>
<script type="text/javascript">bkLib.onDomLoaded(nicEditors.allTextAreas);</script>
	</head>
<body>
<div id="app">		
<?php include('include/sidebar.php');?>
<div class="app-content">
<?php include('include/header.php');?>
<div class="main-content">
<div class="wrap-content container" id="container">

<section id="page-title">
  <div class="row">
    <div class="col-sm-8"><h1 class="mainTitle">Admin | Manage Blogs</h1></div>
    <ol class="breadcrumb"><li>Admin</li><li class="active">Blogs</li></ol>
  </div>
</section>

<div class="container-fluid container-fullw bg-white">
<div class="row"><div class="col-md-12">

<!-- FORM START -->
<form method="post" enctype="multipart/form-data">
<div class="row">

<input type="hidden" name="blog_id" id="blog_id">

<div class="col-md-6">
  <div class="form-group">
    <label>Title</label>
    <input name="title" id="title" class="form-control" required>
  </div>
  <div class="form-group">
    <label>Doctor</label>
    <select name="doctor_id" id="doctor_id" class="form-control" required>
      <option value="">Select Doctor</option>
      <?php
        $docs = mysqli_query($con,"SELECT id, doctorName FROM doctors");
        while($doc = mysqli_fetch_assoc($docs)) {
          echo "<option value='".$doc['id']."'>".$doc['doctorName']."</option>";
        }
      ?>
    </select>
  </div>
</div>

<div class="col-md-6">
  <div class="form-group">
    <label>Image</label>
    <input type="file" name="image" class="form-control">
  </div>
  <div class="form-group">
    <label>Description</label>
    <textarea name="description" id="description" class="form-control" rows="5"></textarea>
  </div>
</div>

</div>
<button type="submit" name="submit" class="btn btn-primary">Save</button>
<button type="reset" class="btn btn-secondary" onclick="clearForm()">Clear</button>
</form>

<hr>

<!-- Display Blogs -->
<table class="table table-bordered">
<thead>
<tr>
  <th>Image</th>
  <th>Title</th>
  <th>Description</th>
  <th>Doctor</th>
  <th>Actions</th>
</tr>
</thead>
<tbody>
<?php
$blogs = mysqli_query($con, "SELECT blogs.*, doctors.doctorName FROM blogs LEFT JOIN doctors ON blogs.doctor_id = doctors.id ORDER BY blogs.id DESC");
while ($blog = mysqli_fetch_assoc($blogs)) {
?>
<tr>
  <td><?php if ($blog['image']) echo "<img src='assets/images/".$blog['image']."' width='80'>"; ?></td>

  <td><?php echo htmlentities($blog['title']); ?></td>

  <td><?php echo substr(strip_tags($blog['description']),0,80).".."; ?></td>

  <td><?php echo htmlentities($blog['doctorName']); ?></td>

  <td>
    <button class="btn btn-sm btn-info" onclick="editBlog('<?php echo $blog['id']; ?>','<?php echo addslashes($blog['title']); ?>','<?php echo $blog['doctor_id']; ?>')">Edit</button>
    <a href="?del=<?php echo $blog['id'];?>" onclick="return confirm('Are you sure?')" class="btn btn-sm btn-danger">Delete</a>
  </td>
</tr>
<?php } ?>
</tbody>
</table>

</div></div></div>

</div></div></div>
<?php include('include/footer.php');?>
</div>

<!-- start: MAIN JAVASCRIPTS -->
<script src="vendor/jquery/jquery.min.js"></script>
		<script src="vendor/bootstrap/js/bootstrap.min.js"></script>
		<script src="vendor/modernizr/modernizr.js"></script>
		<script src="vendor/jquery-cookie/jquery.cookie.js"></script>
		<script src="vendor/perfect-scrollbar/perfect-scrollbar.min.js"></script>
		<script src="vendor/switchery/switchery.min.js"></script>
		<!-- end: MAIN JAVASCRIPTS -->
		<!-- start: JAVASCRIPTS REQUIRED FOR THIS PAGE ONLY -->
		<script src="vendor/maskedinput/jquery.maskedinput.min.js"></script>
		<script src="vendor/bootstrap-touchspin/jquery.bootstrap-touchspin.min.js"></script>
		<script src="vendor/autosize/autosize.min.js"></script>
		<script src="vendor/selectFx/classie.js"></script>
		<script src="vendor/selectFx/selectFx.js"></script>
		<script src="vendor/select2/select2.min.js"></script>
		<script src="vendor/bootstrap-datepicker/bootstrap-datepicker.min.js"></script>
		<script src="vendor/bootstrap-timepicker/bootstrap-timepicker.min.js"></script>
		<!-- end: JAVASCRIPTS REQUIRED FOR THIS PAGE ONLY -->
		<!-- start: CLIP-TWO JAVASCRIPTS -->
		<script src="assets/js/main.js"></script>
		<!-- start: JavaScript Event Handlers for this page -->
		<script src="assets/js/form-elements.js"></script>
		<script>
			jQuery(document).ready(function() {
				Main.init();
				FormElements.init();
			});
		</script>
		<!-- end: JavaScript Event Handlers for this page -->
		<!-- end: CLIP-TWO JAVASCRIPTS -->
	</body>
</html>
<?php } ?>