<?php

//     /psrsearch/XXXX/login  
//     /psrsearch/XXXX/registerZZ



$this->js("d3.min.js");
$this->css();
?>

<style>

.psr-page {
    background-color: #f3f4f8;
    display: flex;
    flex-direction: row;
}

.psr-login {
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    width: 24%;
    padding-top: 10%;
    padding-bottom: 10%;
    padding-left: 4%;
    padding-right: 4%;
}

.psr-login b {
    font-size: 1.5rem;
}

.psr-login .title {
    margin-bottom: 10%;
}

.psr-login #username, .psr-login #password {
    margin-bottom: 10%;
}

.psr-signup {
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    width: 17%;
    color: white;
    background-color: #0A99D8;
    padding-top: 10%;
    padding-bottom: 10%;
    padding-left: 2%;
    padding-right: 2%;
}

.psr-signup b {
    font-size: 1rem;
}

.psr-signup .title {
    margin-bottom: 10%;
}

.psr-pulsar {
	background-size: cover;
        background-position: center center;
        background-image: url('/app/components/com_psrsearch/site/assets/img/pulsar1.jpg');
        width: 59%;
}



</style>
<section class="psr-page">

<div class="psr-login">
	<div class='title'><b>Log in</b></div>
	<label for='username'>Username</label>
	<input type="text" id="username" name="username">
	<label for='password'>Password</label>
	<input type="text" id="password" name="password">
	<div>Forgot your password?</div>
	<div>Log in</div>
	<div>or sign in with</div>
	<div>ORCID</div>
</div>

<div class="psr-signup">
	<div class='title'><b>Don't have an account?</b></div>
	<div>Sign up to join the Pulsar Search Collabortory Database</div>
	<div>Sign up as:</div>
	<div>Student</div>
	<div>Teacher</div>
	<div>Astronomer</div>
	<div>Mentor</div>
</div>

<div class="psr-pulsar">
</div>

</section>


