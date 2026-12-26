@extends('errors.layout')
@section('code', $exception->getStatusCode())
@section('text', 'Radās kļūda. Mēģini vēlāk.')
