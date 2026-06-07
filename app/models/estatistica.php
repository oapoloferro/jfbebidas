<?php
if (!class_exists("Estatistica")) {
    class Estatistica extends Model
    {
        public function vendasHoje()
        {
            $r = mysqli_fetch_assoc(mysqli_query($this->conn,
                "SELECT COUNT(*) as total, IFNULL(SUM(subtotal),0) as valor
                 FROM compras WHERE DATE(created_at) = CURDATE()"));
            return ["total" => (int)$r["total"], "valor" => (float)$r["valor"]];
        }

        public function vendasSemana()
        {
            $r = mysqli_fetch_assoc(mysqli_query($this->conn,
                "SELECT COUNT(*) as total, IFNULL(SUM(subtotal),0) as valor
                 FROM compras WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)"));
            return ["total" => (int)$r["total"], "valor" => (float)$r["valor"]];
        }

        public function vendasMes()
        {
            $r = mysqli_fetch_assoc(mysqli_query($this->conn,
                "SELECT COUNT(*) as total, IFNULL(SUM(subtotal),0) as valor
                 FROM compras WHERE MONTH(created_at) = MONTH(NOW()) AND YEAR(created_at) = YEAR(NOW())"));
            return ["total" => (int)$r["total"], "valor" => (float)$r["valor"]];
        }

        public function vendasTotal()
        {
            $r = mysqli_fetch_assoc(mysqli_query($this->conn,
                "SELECT COUNT(*) as total, IFNULL(SUM(subtotal),0) as valor FROM compras"));
            return ["total" => (int)$r["total"], "valor" => (float)$r["valor"]];
        }

        public function ticketMedio()
        {
            $r = mysqli_fetch_assoc(mysqli_query($this->conn,
                "SELECT IFNULL(AVG(subtotal),0) as ticket FROM compras"));
            return (float)$r["ticket"];
        }

        public function topProdutos($limite = 5)
        {
            $stmt = mysqli_prepare($this->conn,
                "SELECT produto_nome, codigo, SUM(quantidade) as total_qtd, SUM(subtotal) as total_valor
                 FROM compras GROUP BY produto_id, produto_nome, codigo
                 ORDER BY total_qtd DESC LIMIT ?");
            mysqli_stmt_bind_param($stmt, "i", $limite);
            mysqli_stmt_execute($stmt);
            return mysqli_stmt_get_result($stmt);
        }

        public function topVendedores($limite = 5)
        {
            $stmt = mysqli_prepare($this->conn,
                "SELECT usuario_nome, COUNT(*) as total_vendas, SUM(subtotal) as total_valor
                 FROM compras GROUP BY usuario_id, usuario_nome
                 ORDER BY total_valor DESC LIMIT ?");
            mysqli_stmt_bind_param($stmt, "i", $limite);
            mysqli_stmt_execute($stmt);
            return mysqli_stmt_get_result($stmt);
        }

        public function vendasPorDia($dias = 7)
        {
            $stmt = mysqli_prepare($this->conn,
                "SELECT DATE(created_at) as dia, COUNT(*) as total, SUM(subtotal) as valor
                 FROM compras
                 WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL ? DAY)
                 GROUP BY DATE(created_at) ORDER BY dia ASC");
            mysqli_stmt_bind_param($stmt, "i", $dias);
            mysqli_stmt_execute($stmt);
            $res = mysqli_stmt_get_result($stmt);
            $dados = [];
            while ($r = mysqli_fetch_assoc($res)) {
                $dados[] = $r;
            }
            return $dados;
        }

        public function vendasPorCategoria()
        {
            $res = mysqli_query($this->conn,
                "SELECT p.categoria, COUNT(c.id) as total_vendas, SUM(c.subtotal) as total_valor
                 FROM compras c
                 INNER JOIN produtos p ON c.produto_id = p.id
                 GROUP BY p.categoria ORDER BY total_valor DESC");
            $dados = [];
            while ($r = mysqli_fetch_assoc($res)) {
                $dados[] = $r;
            }
            return $dados;
        }

        public function lucroEstimado()
        {
            // Considera 30% de margem de lucro padrão
            $r = mysqli_fetch_assoc(mysqli_query($this->conn,
                "SELECT IFNULL(SUM(subtotal),0) as receita FROM compras"));
            $receita = (float)$r["receita"];
            return [
                "receita" => $receita,
                "lucro_estimado" => $receita * 0.30,
                "margem" => 30
            ];
        }
    }
}