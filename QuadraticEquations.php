<?php
class QuadraticEquation {
    private float $a, $b, $c;

    public function __construct(float $a, float $b, float $c) {
        $this->a = $a; 
        $this->b = $b; 
        $this->c = $c;
    }

    // Getter methods
    public function getA(): float { return $this->a; }
    public function getB(): float { return $this->b; }
    public function getC(): float { return $this->c; }

    public function getDiscriminant(): float {
        return $this->b ** 2 - 4 * $this->a * $this->c;
    }

    public function getRoot1(): ?float {
        $d = $this->getDiscriminant();
        return ($d < 0 || $this->a == 0) ? null : (-$this->b + sqrt($d)) / (2 * $this->a);
    }

    public function getRoot2(): ?float {
        $d = $this->getDiscriminant();
        return ($d < 0 || $this->a == 0) ? null : (-$this->b - sqrt($d)) / (2 * $this->a);
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $eq = new QuadraticEquation((float)$_POST['a'], (float)$_POST['b'], (float)$_POST['c']);
    $a = $eq->getA();
    $b = $eq->getB();
    $c = $eq->getC();
    $discriminant = $eq->getDiscriminant();
    $root1 = $eq->getRoot1();
    $root2 = $eq->getRoot2();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Quadratic Equation Solver</title>
</head>
<body>
<form method="post">
    a: <input type="number" name="a" step="any" required value="<?= $_POST['a'] ?? 1 ?>"><br>
    b: <input type="number" name="b" step="any" required value="<?= $_POST['b'] ?? 1 ?>"><br>
    c: <input type="number" name="c" step="any" required value="<?= $_POST['c'] ?? 1 ?>"><br>
    <input type="submit" value="Solve">
</form>

<?php if (isset($discriminant)): ?>
    <p>Equation: <?= $a ?>x² + <?= $b ?>x + <?= $c ?> = 0</p>
    <p>Discriminant: <?= $discriminant ?></p>
    <p>Root 1: <?= $root1 ?? "No real root" ?></p>
    <p>Root 2: <?= $root2 ?? "No real root" ?></p>
<?php endif; ?>
</body>
</html>
