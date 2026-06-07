<?php
$prod = $prod ?? [];
$categorias = $categorias ?? [];
$erros = $erros ?? [];
$msg = $msg ?? "";
$dark = isset($_COOKIE["tema_escuro"]) && $_COOKIE["tema_escuro"] === "true";
$imgAtual = !empty($prod["imagem"]) ? BASE_URL. "/assets/uploads/produtos/". $prod["imagem"] : null;
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Editar Produto - <?php echo APP_NAME; ?></title>
<link rel="icon" type="image/svg+xml" href="<?php echo BASE_URL; ?>/assets/img/favicon.svg">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Playfair+Display:wght@700;800&display=swap" rel="stylesheet">
<style>
:root{ --bg:#FAFAFA;--bg2:#F5F5F5;--tx:#2C2C2C;--tx-soft:#666; --cd:#FFFFFF;--cb:#EAEAEA;--ir:#D4D4D4; --primary:#FFB800;--primary-dark:#E0A000; --danger:#C0392B;--gold-grad:linear-gradient(135deg,#FFB800 0%,#E0A000 100%);
}
body.dark{ --bg:#0F0F0F;--bg2:#171717;--tx:#E8E8E8;--tx-soft:#999; --cd:#1A1A1A;--cb:#2A2A2A;--ir:#333; --primary:#FFB800;--primary-dark:#E0A000; --danger:#E74C3C;
}
*{box-sizing:border-box;margin:0;padding:0}
body{ font-family:'Inter',system-ui,sans-serif; background:var(--bg); color:var(--tx); padding:40px 20px; display:flex; align-items:center; justify-content:center; min-height:100vh;
}.card{ width:100%; max-width:720px; background:var(--cd); border:1px solid var(--cb); border-radius:16px; box-shadow:0 12px 40px rgba(0,0,0,.10); overflow:hidden;
}
body.dark.card{box-shadow:0 12px 40px rgba(0,0,0,.35)}.card-header{ text-align:center; padding:28px 24px 20px; border-bottom:1px solid var(--cb); background:linear-gradient(180deg,var(--bg2),var(--cd));
}.card-header img{ max-height:58px;
}.card-header h2{ margin-top:14px; font-family:'Playfair Display',serif; font-size:22px; color:var(--tx);
}.card-body{ padding:28px;
} label{ display:block; margin-top:12px; font-size:11px; font-weight:700; color:var(--tx-soft); text-transform:uppercase; letter-spacing:.6px;
}
input,select,textarea{ width:100%; padding:12px 14px; margin-top:6px; border:1px solid var(--ir); border-radius:10px; font-size:14px; font-family:inherit; background:var(--bg); color:var(--tx);
}
input:focus,select:focus,textarea:focus{ outline:0; border-color:var(--primary); box-shadow:0 0 0 4px rgba(255,184,0,.12);
}
textarea{height:90px;resize:vertical}.ln{display:flex;gap:14px}.ln.cp{flex:1}.img-box{ margin-top:12px; border:1px dashed var(--ir); background:var(--bg2); border-radius:12px; padding:18px; text-align:center;
}.img-atual{ display:flex; justify-content:center; margin-bottom:12px;
}.img-atual img{ max-width:180px; max-height:180px; border-radius:12px; border:1px solid var(--cb); object-fit:cover;
}.img-vazia{ color:var(--tx-soft); font-size:13px; margin-bottom:10px;
}.preview-nova{ margin-top:12px; display:none; justify-content:center;
}.preview-nova img{ max-width:180px; max-height:180px; border-radius:12px; border:1px solid var(--cb); object-fit:cover;
}.remover-check{ margin-top:12px; display:flex; align-items:center; gap:8px; justify-content:center; font-size:13px; color:var(--tx-soft);
}.remover-check input{ width:16px; height:16px; accent-color:var(--danger); margin:0;
}.acoes{ display:flex; gap:12px; margin-top:24px;
}.acoes button,.acoes a{ flex:1; padding:13px; font-size:13px; text-align:center; border-radius:10px; text-decoration:none; border:none; cursor:pointer; font-weight:700; text-transform:uppercase; letter-spacing:.6px; font-family:inherit;
}.acoes button{ background:var(--gold-grad); color:#1A1A1A;
}.acoes button:hover{ transform:translateY(-2px); box-shadow:0 8px 20px rgba(255,184,0,.35);
}.acoes a{ background:transparent; color:var(--tx-soft); border:1px solid var(--cb); display:flex; align-items:center; justify-content:center; gap:8px;
}.acoes a:hover{ background:var(--bg2);
}.alerta{ padding:12px 14px; border-radius:8px; font-size:13px; margin-bottom:16px; background:rgba(192,57,43,.08); color:var(--danger); border-left:3px solid var(--danger); font-weight:500;
}.alerta ul{margin:6px 0 0 18px} @media(max-width:768px){.ln{flex-direction:column}.acoes{flex-direction:column}
}






</style>
</head>
<body class="<?php echo $dark ? "dark" : ""; ?>"> <div class="card"> <div class="card-header"> <a href="<?php echo linkRota("produto", "index"); ?>"> <img src="<?php echo BASE_URL; ?>/assets/img/logo-horizontal.svg" alt="<?php echo APP_NAME; ?>"> </a> <h2>Editar Produto</h2> </div> <div class="card-body"> <?php if (!empty($erros)): ?> <div class="alerta"> <ul> <?php foreach ($erros as $e): ?> <li><?php echo htmlspecialchars($e); ?></li> <?php endforeach; ?> </ul> </div> <?php endif; ?> <form method="POST" action="<?php echo linkRota("produto", "editar", ["id" => $prod["id"]]); ?>" enctype="multipart/form-data"> <?php echo campoCsrf(); ?> <div class="ln"> <div class="cp"> <label>Nome</label> <input type="text" name="nome" value="<?php echo htmlspecialchars($prod["nome"]); ?>" required> </div> <div class="cp"> <label>Categoria</label> <select name="categoria" required> <?php foreach ($categorias as $c): ?> <option value="<?php echo htmlspecialchars($c); ?>" <?php echo $prod["categoria"] === $c ? "selected" : ""; ?>> <?php echo htmlspecialchars($c); ?> </option> <?php endforeach; ?> </select> </div> </div> <div class="ln"> <div class="cp"> <label>Código</label> <input type="text" name="codigo" value="<?php echo htmlspecialchars($prod["codigo"]); ?>" required> </div> <div class="cp"> <label>Preço (R$)</label> <input type="text" name="preco" value="<?php echo number_format((float) $prod["preco"], 2, ",", ""); ?>" required> </div> <div class="cp"> <label>Quantidade</label> <input type="number" name="quantidade" value="<?php echo $prod["quantidade"]; ?>" required min="0"> </div> </div> <label>Descrição</label> <textarea name="descricao" required><?php echo htmlspecialchars($prod["descricao"]); ?></textarea> <label>Imagem do Produto</label> <div class="img-box"> <?php if ($imgAtual): ?> <div class="img-atual"> <img src="<?php echo $imgAtual; ?>" alt="Imagem atual"> </div> <div class="remover-check"> <input type="checkbox" name="remover_imagem" id="remover_imagem" value="1"> <label for="remover_imagem" style="margin:0;font-size:13px;text-transform:none;letter-spacing:0;font-weight:500;color:var(--danger)"> Remover imagem atual </label> </div> <?php else: ?> <div class="img-vazia">Nenhuma imagem cadastrada para este produto.</div> <?php endif; ?> <input type="file" name="imagem" id="imagem" accept="image/*"> <div style="font-size:12px;color:var(--tx-soft);margin-top:8px"> Envie uma nova imagem para substituir a atual. </div> <div class="preview-nova" id="previewNova"> <img id="previewNovaImg" src="" alt="Nova imagem"> </div> </div> <div class="acoes"> <button type="submit"><?php echo function_exists("icone") ? icone("salvar", 16) : ""; ?> Salvar</button> <a href="<?php echo linkRota("produto", "index"); ?>"> <?php echo function_exists("icone") ? icone("voltar", 16) : ""; ?> Voltar </a> </div> </form> </div>
</div> <script>
document.addEventListener("DOMContentLoaded", function(){ const input = document.getElementById("imagem"); const preview = document.getElementById("previewNova"); const img = document.getElementById("previewNovaImg"); if(input){ input.addEventListener("change", function(){ const file = this.files[0]; if(file){ const reader = new FileReader(); reader.onload = function(e){ img.src = e.target.result; preview.style.display = "flex"; }; reader.readAsDataURL(file); } else { preview.style.display = "none"; img.src = ""; } }); }
});
</script> </body>
</html>