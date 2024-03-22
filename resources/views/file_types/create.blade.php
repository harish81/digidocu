@extends('layouts.app')
@section('title','Novo Tipo de '.ucfirst(config('settings.file_label_singular')))
@section('content')
    <section class="content-header">
        <h1>
            Tipo de {{ucfirst(config('settings.file_label_singular'))}}
        </h1>
    </section>
    <div class="content">
        <div class="box box-primary">

            <div class="box-body">
                <div class="row">
                    {!! Form::open(['route' => 'fileTypes.store']) !!}

                        @include('file_types.fields')

                    {!! Form::close() !!}
                </div>
            </div>
        </div>
    </div>
@endsection
