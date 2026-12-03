@extends('layouts.app') @section('content')<h1>Crear usuario</h1><form method="post" action="{{ route('usuarios.store') }}">@csrf @include('users.form')<button>Guardar</button></form>@endsection
