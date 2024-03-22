<!-- Name Field -->
<div class="form-group">
    {!! Form::label('name', 'Nome:') !!}
    <p>{{ $fileType->name }}</p>
</div>


<!-- No Of Files Field -->
<div class="form-group">
    {!! Form::label('no_of_files', 'Qtd. de Arquivos:') !!}
    <p>{{ $fileType->no_of_files }}</p>
</div>


<!-- Labels Field -->
<div class="form-group">
    {!! Form::label('labels', 'Marcadores:') !!}
    <p>{{ $fileType->labels }}</p>
</div>


<!-- File Validations Field -->
<div class="form-group">
    {!! Form::label('file_validations', 'Validações de arquivo:') !!}
    <p>{{ $fileType->file_validations }}</p>
</div>


<!-- File Maxsize Field -->
<div class="form-group">
    {!! Form::label('file_maxsize', 'Tamanho máximo do arquivo:') !!}
    <p>{{ $fileType->file_maxsize }} MB</p>
</div>


<!-- Created At Field -->
<div class="form-group">
    {!! Form::label('created_at', 'Criado em:') !!}
    <p>{{ formatDateTime($fileType->created_at) }}</p>
</div>


<!-- Updated At Field -->
<div class="form-group">
    {!! Form::label('updated_at', 'Atualizado em:') !!}
    <p>{{ formatDateTime($fileType->updated_at) }}</p>
</div>


