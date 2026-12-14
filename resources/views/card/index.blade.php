@extends('layouts.app')

@section('title', 'สร้างการ์ดอวยพร')

@section('content')
    <h1>สร้างการ์ดอวยพร</h1>
    <form action="{{route('card.index')}}" method="get">
        <label for="">ส่งถึง</label>
        <input type="text" name="to" require>
        <br>
        <label for="">จาก</label>
        <input type="text" name="from" require>
        <br>
        <label for="">คำอวยพร</label>
        <input type="text" name="wish" require>
        <br>
        <button type="submit">สร้างการ์ด</button>
    </form>


