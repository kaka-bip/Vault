<?php

class Usuario
{
    private $conn;
    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function cadastrarUsuario($nome, $email, $senha)
    {
        $senha_hash = password_hash($senha, PASSWORD_DEFAULT);

            $sql = "INSERT INTO usuarios (nome, email, senha_hash)  VALUES (:nome, :email, :senha_hash)";

            $stmt = $this->conn->prepare($sql);

            $stmt->bindParam(':nome', $nome);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':senha_hash', $senha_hash);

            return $stmt->execute();
    }
    public function buscarPorEmail($email)
    {
        $sql = "SELECT * FROM usuarios WHERE email = :email";

        $stmt = $this->conn->prepare($sql);

        $stmt->bindParam(':email', $email);

        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function criarTransacao($usuarioId, $tipo, $descricao, $categoria, $valor, $data)
    {
        $sql = "INSERT INTO transacoes
                (usuario_id, tipo, descricao, categoria, valor, data_movimentacao)
                VALUES (:usuario_id, :tipo, :descricao, :categoria, :valor, :data_movimentacao)";
        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':usuario_id' => $usuarioId,
            ':tipo' => $tipo,
            ':descricao' => $descricao,
            ':categoria' => $categoria,
            ':valor' => $valor,
            ':data_movimentacao' => $data,
        ]);
    }

    public function listarTransacoes($usuarioId, $limite = 50)
    {
        $limite = max(1, min((int) $limite, 100));
        $sql = "SELECT id, tipo, descricao, categoria, valor, data_movimentacao
                FROM transacoes
                WHERE usuario_id = :usuario_id
                ORDER BY data_movimentacao DESC, id DESC
                LIMIT {$limite}";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':usuario_id' => $usuarioId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obterResumo($usuarioId)
    {
        $sql = "SELECT
                    COALESCE(SUM(CASE WHEN tipo = 'receita' THEN valor ELSE 0 END), 0) AS receitas,
                    COALESCE(SUM(CASE WHEN tipo = 'despesa' THEN valor ELSE 0 END), 0) AS despesas
                FROM transacoes
                WHERE usuario_id = :usuario_id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':usuario_id' => $usuarioId]);
        $resumo = $stmt->fetch(PDO::FETCH_ASSOC);
        $resumo['saldo'] = (float) $resumo['receitas'] - (float) $resumo['despesas'];

        return $resumo;
    }

    public function excluirTransacao($usuarioId, $transacaoId)
    {
        $stmt = $this->conn->prepare(
            'DELETE FROM transacoes WHERE id = :id AND usuario_id = :usuario_id'
        );

        return $stmt->execute([
            ':id' => $transacaoId,
            ':usuario_id' => $usuarioId,
        ]);
    }

    public function atualizarTransacao($usuarioId, $transacaoId, $tipo, $descricao, $categoria, $valor, $data)
    {
        $stmt = $this->conn->prepare(
            'UPDATE transacoes SET tipo = :tipo, descricao = :descricao, categoria = :categoria,
             valor = :valor, data_movimentacao = :data_movimentacao
             WHERE id = :id AND usuario_id = :usuario_id'
        );

        return $stmt->execute([
            ':tipo' => $tipo,
            ':descricao' => $descricao,
            ':categoria' => $categoria,
            ':valor' => $valor,
            ':data_movimentacao' => $data,
            ':id' => $transacaoId,
            ':usuario_id' => $usuarioId,
        ]);
    }

    public function criarTokenAcesso($usuarioId, $selector, $tokenHash, $expiraEm)
    {
        $this->conn->prepare('DELETE FROM tokens_acesso WHERE usuario_id = :usuario_id OR expira_em < NOW()')
            ->execute([':usuario_id' => $usuarioId]);
        $stmt = $this->conn->prepare('INSERT INTO tokens_acesso (usuario_id, selector, token_hash, expira_em) VALUES (:usuario_id, :selector, :token_hash, :expira_em)');
        return $stmt->execute([':usuario_id' => $usuarioId, ':selector' => $selector, ':token_hash' => $tokenHash, ':expira_em' => $expiraEm]);
    }

    public function buscarPorTokenAcesso($selector, $tokenHash)
    {
        $stmt = $this->conn->prepare('SELECT u.* FROM tokens_acesso t INNER JOIN usuarios u ON u.id = t.usuario_id WHERE t.selector = :selector AND t.token_hash = :token_hash AND t.expira_em > NOW()');
        $stmt->execute([':selector' => $selector, ':token_hash' => $tokenHash]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function criarTokenRecuperacao($usuarioId, $tokenHash, $expiraEm)
    {
        $this->conn->prepare('DELETE FROM tokens_recuperacao WHERE usuario_id = :usuario_id OR expira_em < NOW()')
            ->execute([':usuario_id' => $usuarioId]);
        $stmt = $this->conn->prepare('INSERT INTO tokens_recuperacao (usuario_id, token_hash, expira_em) VALUES (:usuario_id, :token_hash, :expira_em)');
        return $stmt->execute([':usuario_id' => $usuarioId, ':token_hash' => $tokenHash, ':expira_em' => $expiraEm]);
    }

    public function redefinirSenha($tokenHash, $senhaHash)
    {
        $this->conn->beginTransaction();
        $stmt = $this->conn->prepare('SELECT usuario_id FROM tokens_recuperacao WHERE token_hash = :token_hash AND expira_em > NOW() AND usado_em IS NULL');
        $stmt->execute([':token_hash' => $tokenHash]);
        $token = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$token) {
            $this->conn->rollBack();
            return false;
        }
        $this->conn->prepare('UPDATE usuarios SET senha_hash = :senha_hash WHERE id = :id')->execute([':senha_hash' => $senhaHash, ':id' => $token['usuario_id']]);
        $this->conn->prepare('UPDATE tokens_recuperacao SET usado_em = NOW() WHERE token_hash = :token_hash')->execute([':token_hash' => $tokenHash]);
        $this->conn->commit();
        return true;
    }
}

