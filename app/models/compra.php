<?php
if (!class_exists("Compra")) {
    class Compra extends Model
    {
                public function listar($limite = 1000, $offset = 0)
        {
            $limite = (int)$limite;
            $offset = (int)$offset;

            if ($limite < 1) {
                $limite = 1000;
            }

            if ($limite > 5000) {
                $limite = 5000;
            }

            if ($offset < 0) {
                $offset = 0;
            }

            $stmt = mysqli_prepare(
                $this->conn,
                "SELECT * FROM compras ORDER BY created_at DESC LIMIT ? OFFSET ?"
            );

            if (!$stmt) {
                return mysqli_query(
                    $this->conn,
                    "SELECT * FROM compras ORDER BY created_at DESC LIMIT 1000"
                );
            }

            mysqli_stmt_bind_param($stmt, "ii", $limite, $offset);
            mysqli_stmt_execute($stmt);

            return mysqli_stmt_get_result($stmt);
        }

        public function totais()
        {
            return mysqli_fetch_assoc(
                mysqli_query(
                    $this->conn,
                    "SELECT COUNT(*) as total, IFNULL(SUM(subtotal),0) as subtotal FROM compras",
                ),
            );
        }

        public function registrar(
            $pid,
            $pnome,
            $cod,
            $qtd,
            $preco,
            $sub,
            $uid,
            $unome,
        ) {
            $stmt = mysqli_prepare(
                $this->conn,
                "INSERT INTO compras (produto_id,produto_nome,codigo,quantidade,preco_unitario,subtotal,usuario_id,usuario_nome) VALUES (?,?,?,?,?,?,?,?)",
            );
            // Tipos corretos: produto_id(i), produto_nome(s), codigo(s), quantidade(i), preco(d), subtotal(d), usuario_id(i), usuario_nome(s).
            mysqli_stmt_bind_param(
                $stmt,
                "issiddis",
                $pid,
                $pnome,
                $cod,
                $qtd,
                $preco,
                $sub,
                $uid,
                $unome,
            );
            $ok = mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            return $ok;
        }
    }
}
