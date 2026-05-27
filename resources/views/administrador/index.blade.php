<div>

    <form action="{{ route('administrador.add') }}" method="post">

        @csrf

        <label>Nome</label>
        <input type="text" name="nome">

        <label>Email</label>
        <input type="text" name="email">

        <label>Telefone</label>
        <input type="text" name="telefone">

        <label>CPF</label>
        <input type="text" name="cpf">

        <label>Usuario</label>
        <input type="text" name="usuario">

        <label>Senha</label>
        <input type="password" name="senha">

        <label>Status</label>
        <input type="text" name="status">

        <button type="submit">Salvar</button>

        @isset($success)
            <h1>{{ $success }}</h1>
        @endisset

    </form>

    @isset($administradores)

        @foreach($administradores as $administrador)

            <h3>{{ $administrador->nome }}</h3>
            <h3>{{ $administrador->email }}</h3>

        @endforeach

    @endisset

</div>