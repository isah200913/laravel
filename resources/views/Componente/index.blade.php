<div>

    <form action="{{ route('componente.add') }}" method="post">

        @csrf

        <label>Nome</label>
        <input type="text" name="nome">

        <label>Hora Inicio</label>
        <input type="datetime-local" name="hora_inicio">

        <label>Hora Fim</label>
        <input type="datetime-local" name="hora_fim">

        <button type="submit">Salvar</button>

        @isset($success)
            <h1>{{ $success }}</h1>
        @endisset

    </form>

    @isset($componentes)

        @foreach($componentes as $componente)

            <h3>{{ $componente->nome }}</h3>
            <h3>{{ $componente->hora_inicio }}</h3>
            <h3>{{ $componente->hora_fim }}</h3>

        @endforeach

    @endisset

</div>