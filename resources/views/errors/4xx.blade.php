@extends('errors.layout')
@section('code', $exception->getStatusCode())
@section('text', 'Pieprasījumu nevar izpildīt.')
