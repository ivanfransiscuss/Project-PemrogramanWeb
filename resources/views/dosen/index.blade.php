@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Katalog Dosen Pembimbing PKM</h1>

    <form method="get' action="{{ route('dosen.index') }}" style="margin-bottom