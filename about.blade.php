@extends('layouts.app')

@section('title', 'About')

@section('content')

<h2>About Page</h2>

<p>
เว็บไซต์นี้เป็นตัวอย่างการใช้งาน Laravel Blade Template
</p>

<hr>

<h3>Developer Information</h3>

<table border="1" cellpadding="10" cellspacing="0">
    <tr>
        <th>Name</th>
        <td>Prakasit</td>
    </tr>

    <tr>
        <th>Student ID</th>
        <td>6714421031</td>
    </tr>

    <tr>
        <th>Course</th>
        <td>Web Application Development</td>
    </tr>

    <tr>
        <th>Framework</th>
        <td>Laravel 12</td>
    </tr>

    <tr>
        <th>Language</th>
        <td>PHP</td>
    </tr>
</table>

<p>
Blade Template ช่วยให้สามารถใช้ Layout ร่วมกันหลายหน้า
ทำให้โค้ดเป็นระเบียบและแก้ไขได้ง่าย
</p>

@endsection