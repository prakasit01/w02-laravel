@extends('layouts.app')

@section('title', 'Contact')

@section('content')

<h2>Contact Page</h2>

<p>
หากต้องการติดต่อ สามารถกรอกข้อมูลด้านล่าง
</p>

<hr>

<form>

<label>Full Name</label><br>
<input type="text" placeholder="Enter your name">

<br><br>

<label>Email</label><br>
<input type="email" placeholder="Enter your email">

<br><br>

<label>Phone</label><br>
<input type="text" placeholder="Enter your phone number">

<br><br>

<label>Message</label><br>
<textarea rows="5" cols="50"></textarea>

<br><br>

<button type="submit">Send</button>

</form>

@endsection