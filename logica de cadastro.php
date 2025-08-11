<?php
// cadastrar_livro.php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $titulo = $_POST['titulo'];
  $autor = $_POST['autor'];
  $isbn = $_POST['isbn'];
  $quantidade = $_POST['quantidade'];

  // Conexão com o banco de dados
  $conn = new mysqli("localhost", "root", "", "biblioteca");

  if ($conn->connect_error) {
    die("Conexão falhou: " . $conn->connect_error);
  }

  // Inserir dados no banco
  $sql = "INSERT INTO livros (titulo, autor, isbn, quantidade) VALUES ('$titulo', '$autor', '$isbn', '$quantidade')";

  if ($conn->query($sql) === TRUE) {
    echo "Livro cadastrado com sucesso!";
  } else {
    echo "Erro: " . $sql . "<br>" . $conn->error;
  }

  $conn->close();
}
?>
