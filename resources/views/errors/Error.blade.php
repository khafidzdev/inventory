@extends('templates.error')
@section('title', ($status ?? 500) . ' - Terjadi Kesalahan')
@section('code', $status ?? 500)
@section('heading', 'OOPS!')
@section('message', 'Terjadi kesalahan saat memproses permintaan Anda.')

