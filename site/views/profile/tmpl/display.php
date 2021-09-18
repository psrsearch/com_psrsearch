<?php

$this->js("d3.min.js");
$this->css();
?>

<style>

.psr-page {
    background-color: #f3f4f8;
    display: flex;
    flex-direction: column;
}

.psr-header {
    display: flex;
    flex-direction: row;
    background-color: white;
    padding-top: 20px;
    padding-left: 50px;
    padding-right: 50px;
    padding-bottom: 20px;
}

.psr-info {
   width: 50%;
}

.psr-info b {
   font-size: 200%;
}

.psr-section {
    display: flex;
    flex-direction: column;
    background-color: white;
    margin-top:25px;
    margin-left:100px;
    margin-right:100px;
}

.psr-divider {
    border-width: 2px;
    border-top-style: solid;
    border-color: #f3f4f8;
}

.psr-flexrow {
    display: flex;
    flex-direction: row;
    justify-content: space-between;
}

</style>
<section class="psr-page">

<div class="psr-header">
	<div class="psr-info"><p><b>Profile</b></p></div>
</div>

<div class="psr-section">
	<div class="psr-title"><b>Account Information</b></div>
	<div class="psr-divider"></div>
	<div>First name</div>
	<div><textarea></textarea></div>
	<div>Last name</div>
	<div><textarea></textarea></div>
	<div>Email</div>
	<div><textarea></textarea></div>
        <div class="sma-check"><b>Update account information</b></div>
</div>

<div class="psr-section">
	<div class="psr-title"><b>Update Password</b></div>
	<div class="psr-divider"></div>
	<div>Password</div>
	<div><textarea></textarea></div>
	<div>Confirm password</div>
	<div><textarea></textarea></div>
        <div class="sma-check"><b>Update password</b></div>
</div>


<div class="psr-section">
	<div class="psr-title"><b>Update Username</b></div>
	<div class="psr-divider"></div>
	<div>Username</div>
	<div><textarea></textarea></div>
	<div>Confirm username</div>
	<div><textarea></textarea></div>
        <div class="sma-check"><b>Update username</b></div>
</div>


</section>

