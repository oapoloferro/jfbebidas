<?php
if (!class_exists("Produto")) { class Produto extends Model { public function buscarPorId($id) { $stmt = mysqli_prepare($this->conn, "SELECT * FROM produtos WHERE id=?"); mysqli_stmt_bind_param($stmt, "i", $id); mysqli_stmt_execute($stmt); $r = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt)); mysqli_stmt_close($stmt); return $r; } public function verificarCodigoDuplicado($codigo, $idIgnorar = 0) { $stmt = mysqli_prepare($this->conn, "SELECT id FROM produtos WHERE codigo=? AND id!=?"); mysqli_stmt_bind_param($stmt, "si", $codigo, $idIgnorar); mysqli_stmt_execute($stmt); $existe = mysqli_num_rows(mysqli_stmt_get_result($stmt)) > 0; mysqli_stmt_close($stmt); return $existe; } public function listar($pesquisa = "", $filtro = "") { $sql = "SELECT * FROM produtos WHERE 1=1"; if (!empty($pesquisa)) { $sql.= " AND (nome LIKE ? OR categoria LIKE ? OR codigo LIKE ? OR descricao LIKE ?)"; } if ($filtro === "disponivel") $sql.= " AND quantidade > 5"; elseif ($filtro === "baixo") $sql.= " AND quantidade > 0 AND quantidade <= 5"; elseif ($filtro === "esgotado") $sql.= " AND quantidade = 0"; $sql.= " ORDER BY id DESC"; $stmt = mysqli_prepare($this->conn, $sql); if (!empty($pesquisa)) { $p = "%{$pesquisa}%"; mysqli_stmt_bind_param($stmt, "ssss", $p, $p, $p, $p); } mysqli_stmt_execute($stmt); return mysqli_stmt_get_result($stmt); } public function resumo() { $r = mysqli_fetch_assoc(mysqli_query($this->conn, "SELECT COUNT(*) as total_produtos, IFNULL(SUM(quantidade),0) as total_itens, SUM(CASE WHEN quantidade = 0 THEN 1 ELSE 0 END) as esgotados, IFNULL(SUM(preco * quantidade),0) as valor_total FROM produtos")); return [ "total_produtos" => $r["total_produtos"] ?? 0, "total_itens" => $r["total_itens"] ?? 0, "esgotados" => $r["esgotados"] ?? 0, "valor_total" => $r["valor_total"] ?? 0 ]; } public function inserir($nome, $cat, $cod, $preco, $qtd, $desc, $imagem = null) { $stmt = mysqli_prepare($this->conn, "INSERT INTO produtos (nome,categoria,codigo,preco,quantidade,descricao,imagem) VALUES (?,?,?,?,?,?,?)"); mysqli_stmt_bind_param($stmt, "sssdiss", $nome, $cat, $cod, $preco, $qtd, $desc, $imagem); $ok = mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt); return $ok; } public function atualizar($id, $nome, $cat, $cod, $preco, $qtd, $desc, $imagem = null, $alterarImagem = false) {
            if ($alterarImagem) {
                $stmt = mysqli_prepare($this->conn, "UPDATE produtos SET nome=?,categoria=?,codigo=?,preco=?,quantidade=?,descricao=?,imagem=? WHERE id=?");
                mysqli_stmt_bind_param($stmt, "sssdissi", $nome, $cat, $cod, $preco, $qtd, $desc, $imagem, $id);
            } else {
                $stmt = mysqli_prepare($this->conn, "UPDATE produtos SET nome=?,categoria=?,codigo=?,preco=?,quantidade=?,descricao=? WHERE id=?");
                mysqli_stmt_bind_param($stmt, "sssdisi", $nome, $cat, $cod, $preco, $qtd, $desc, $id);
            }

            $ok = mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            return $ok;
        } public function registrarVendaEstoque($id, $qtd = 1) { $stmt = mysqli_prepare($this->conn, "UPDATE produtos SET quantidade=quantidade-? WHERE id=? AND quantidade>=?"); mysqli_stmt_bind_param($stmt, "iii", $qtd, $id, $qtd); $ok = mysqli_stmt_execute($stmt); $afetadas = mysqli_stmt_affected_rows($stmt); mysqli_stmt_close($stmt); return $ok && $afetadas > 0; } public function excluir($id) {
            $id = (int)$id;

            if ($id <= 0) {
                return false;
            }

            $imagem = null;

            $stmtImg = mysqli_prepare($this->conn, "SELECT imagem FROM produtos WHERE id=?");
            if ($stmtImg) {
                mysqli_stmt_bind_param($stmtImg, "i", $id);
                mysqli_stmt_execute($stmtImg);
                $rowImg = mysqli_fetch_assoc(mysqli_stmt_get_result($stmtImg));
                mysqli_stmt_close($stmtImg);

                if (is_array($rowImg) && !empty($rowImg["imagem"])) {
                    $imagem = (string)$rowImg["imagem"];
                }
            }

            $stmt = mysqli_prepare($this->conn, "DELETE FROM produtos WHERE id=?");
            mysqli_stmt_bind_param($stmt, "i", $id);
            $ok = mysqli_stmt_execute($stmt);
            $afetadas = mysqli_stmt_affected_rows($stmt);
            mysqli_stmt_close($stmt);

            if ($ok && $afetadas > 0 && $imagem !== null && $imagem !== "") {
                $imagemNormalizada = str_replace(["\\", "\0"], "/", $imagem);
                $nomeArquivo = basename($imagemNormalizada);

                $extensao = strtolower(pathinfo($nomeArquivo, PATHINFO_EXTENSION));
                $extensoesPermitidas = ["jpg", "jpeg", "png", "webp"];

                if ($nomeArquivo !== "" && $imagemNormalizada === $nomeArquivo && in_array($extensao, $extensoesPermitidas, true)) {
                    $dirUpload = APP_PATH . "/assets/uploads/produtos";
                    $arquivo = $dirUpload . "/" . $nomeArquivo;

                    $dirReal = realpath($dirUpload);
                    $arquivoReal = realpath($arquivo);

                    if (
                        $dirReal !== false &&
                        $arquivoReal !== false &&
                        strpos($arquivoReal, $dirReal . DIRECTORY_SEPARATOR) === 0 &&
                        is_file($arquivoReal)
                    ) {
                        @unlink($arquivoReal);
                    }
                }
            }

            return $ok;
        } }
}