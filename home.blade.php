@extends('layouts.app')

@section('title', 'Home')

@section('content')

<h2>Home Page</h2>

<p>
ยินดีต้อนรับเข้าสู่เว็บไซต์ตัวอย่างที่สร้างด้วย Laravel Blade Template
</p>

<hr>

<h3>Laravel Features</h3>

<ul>
    <li>Blade Template Engine</li>
    <li>Reusable Layout</li>
    <li>Routing</li>
    <li>View Management</li>
    <li>MVC Architecture</li>
</ul>

<h3>About This Website</h3>

<p>
เว็บไซต์นี้จัดทำขึ้นเพื่อศึกษาการใช้งาน Blade Template
ใน Laravel โดยใช้ Layout หลักร่วมกันหลายหน้า
เพื่อลดการเขียนโค้ดซ้ำและทำให้ดูแลเว็บไซต์ได้ง่ายขึ้น
</p>

<p>
สามารถคลิกเมนูด้านบนเพื่อไปยังหน้า About และ Contact ได้
</p>

@endsection