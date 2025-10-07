<?php
// INTERFAZ
interface FiguraGeometrica {
    public function calcularArea();
    public function calcularPerimetro();
}

// CLASE ABSTRACTA
abstract class Figura implements FiguraGeometrica {
    protected $nombre;
    
    public function __construct($nombre) {
        $this->nombre = $nombre;
    }
    
    public function getNombre() {
        return $this->nombre;
    }
}

// CLASE RECTANGULO
class Rectangulo extends Figura {
    private $base;
    private $altura;
    
    public function __construct($base, $altura) {
        parent::__construct("Rectángulo");
        $this->base = $base;
        $this->altura = $altura;
    }
    
    public function calcularArea() {
        return $this->base * $this->altura;
    }
    
    public function calcularPerimetro() {
        return 2 * ($this->base + $this->altura);
    }
    
    public function getBase() { return $this->base; }
    public function getAltura() { return $this->altura; }
}

// CLASE TRIANGULO
class Triangulo extends Figura {
    private $base;
    private $altura;
    private $lado1;
    private $lado2;
    private $lado3;
    
    public function __construct($base, $altura, $lado1, $lado2, $lado3) {
        parent::__construct("Triángulo");
        $this->base = $base;
        $this->altura = $altura;
        $this->lado1 = $lado1;
        $this->lado2 = $lado2;
        $this->lado3 = $lado3;
    }
    
    public function calcularArea() {
        return ($this->base * $this->altura) / 2;
    }
    
    public function calcularPerimetro() {
        return $this->lado1 + $this->lado2 + $this->lado3;
    }
    
    public function getBase() { return $this->base; }
    public function getAltura() { return $this->altura; }
    public function getLados() { return [$this->lado1, $this->lado2, $this->lado3]; }
}

// CLASE CIRCULO
class Circulo extends Figura {
    private $radio;
    
    public function __construct($radio) {
        parent::__construct("Círculo");
        $this->radio = $radio;
    }
    
    public function calcularArea() {
        return pi() * pow($this->radio, 2);
    }
    
    public function calcularPerimetro() {
        return 2 * pi() * $this->radio;
    }
    
    public function getRadio() { return $this->radio; }
}

// PROCESAR FORMULARIOS
$resultado = null;
$figura_tipo = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['btn_rectangulo'])) {
        $base = floatval($_POST['base_rect']);
        $altura = floatval($_POST['altura_rect']);
        $resultado = new Rectangulo($base, $altura);
        $figura_tipo = "rectangulo";
    }
    elseif (isset($_POST['btn_triangulo'])) {
        $base = floatval($_POST['base_tri']);
        $altura = floatval($_POST['altura_tri']);
        $lado1 = floatval($_POST['lado1']);
        $lado2 = floatval($_POST['lado2']);
        $lado3 = floatval($_POST['lado3']);
        $resultado = new Triangulo($base, $altura, $lado1, $lado2, $lado3);
        $figura_tipo = "triangulo";
    }
    elseif (isset($_POST['btn_circulo'])) {
        $radio = floatval($_POST['radio']);
        $resultado = new Circulo($radio);
        $figura_tipo = "circulo";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Programa POO - Figuras Geometricas</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .container {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1, h2, h3 {
            color: #333;
        }
        .form-group {
            margin-bottom: 15px;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            background-color: #f9f9f9;
        }
        label {
            display: inline-block;
            width: 120px;
            font-weight: bold;
        }
        input[type="number"] {
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
            width: 150px;
        }
        input[type="submit"] {
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            margin-top: 10px;
        }
        input[type="submit"]:hover {
            background-color: #45a049;
        }
        .resultado {
            background-color: #e8f5e8;
            padding: 15px;
            border-radius: 5px;
            margin-top: 20px;
            border-left: 4px solid #4CAF50;
        }
        .figura-info {
            background-color: #e3f2fd;
            padding: 10px;
            margin: 10px 0;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Programa POO - Figuras Geometricas</h1>
        
        <!-- Mostrar resultados si hay cálculo -->
        <?php if ($resultado): ?>
        <div class="resultado">
            <h2>Resultado: <?php echo $resultado->getNombre(); ?></h2>
            <div class="figura-info">
                <?php if ($figura_tipo == "rectangulo"): ?>
                    <p><strong>Base:</strong> <?php echo $resultado->getBase(); ?></p>
                    <p><strong>Altura:</strong> <?php echo $resultado->getAltura(); ?></p>
                <?php elseif ($figura_tipo == "triangulo"): ?>
                    <p><strong>Base:</strong> <?php echo $resultado->getBase(); ?></p>
                    <p><strong>Altura:</strong> <?php echo $resultado->getAltura(); ?></p>
                    <p><strong>Lados:</strong> <?php echo implode(", ", $resultado->getLados()); ?></p>
                <?php elseif ($figura_tipo == "circulo"): ?>
                    <p><strong>Radio:</strong> <?php echo $resultado->getRadio(); ?></p>
                <?php endif; ?>
            </div>
            <p><strong>Área:</strong> <?php echo number_format($resultado->calcularArea(), 2); ?></p>
            <p><strong>Perímetro:</strong> <?php echo number_format($resultado->calcularPerimetro(), 2); ?></p>
        </div>
        <?php endif; ?>

        <h2>Ingresar Datos</h2>

        <!-- Formulario Rectángulo -->
        <div class="form-group">
            <h3>Rectángulo</h3>
            <form method="POST">
                <label>Base:</label>
                <input type="number" name="base_rect" step="0.1" min="0.1" required><br><br>
                <label>Altura:</label>
                <input type="number" name="altura_rect" step="0.1" min="0.1" required><br>
                <input type="submit" name="btn_rectangulo" value="Calcular Rectángulo">
            </form>
        </div>

        <!-- Formulario Triángulo -->
        <div class="form-group">
            <h3>Triángulo</h3>
            <form method="POST">
                <label>Base:</label>
                <input type="number" name="base_tri" step="0.1" min="0.1" required><br><br>
                <label>Altura:</label>
                <input type="number" name="altura_tri" step="0.1" min="0.1" required><br><br>
                <label>Lado 1:</label>
                <input type="number" name="lado1" step="0.1" min="0.1" required><br><br>
                <label>Lado 2:</label>
                <input type="number" name="lado2" step="0.1" min="0.1" required><br><br>
                <label>Lado 3:</label>
                <input type="number" name="lado3" step="0.1" min="0.1" required><br>
                <input type="submit" name="btn_triangulo" value="Calcular Triángulo">
            </form>
        </div>

        <!-- Formulario Círculo -->
        <div class="form-group">
            <h3>Círculo</h3>
            <form method="POST">
                <label>Radio:</label>
                <input type="number" name="radio" step="0.1" min="0.1" required><br>
                <input type="submit" name="btn_circulo" value="Calcular Círculo">
            </form>
        </div>
    </div>
</body>
</html>