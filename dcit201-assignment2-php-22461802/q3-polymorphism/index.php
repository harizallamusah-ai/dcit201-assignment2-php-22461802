<?php
declare(strict_types=1);

// Name: Musah Harizalla Bansua | Student ID: 22461802 | Question 3

enum Network: string
{
    case MTN = 'MTN';
    case Telecel = 'Telecel';
    case AirtelTigo = 'AirtelTigo';
}

interface PaymentMethod
{
    public function getName(): string;
    public function getFee(float $amount): float;
}

class MobileMoney implements PaymentMethod
{
    public function __construct(
        private Network $network,
        private string $phone
    ) {
        if (!preg_match('/^0\d{9}$/', $phone)) {
            throw new InvalidArgumentException("Phone number must be 10 digits and start with 0.");
        }
    }

    public function getName(): string
    {
        return $this->network->value . " Mobile Money (" . $this->phone . ")";
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.01;
    }
}

class CardPayment implements PaymentMethod
{
    public function __construct(private string $cardNumber)
    {
    }

    public function getName(): string
    {
        return "Card ending " . substr($this->cardNumber, -4);
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.025;
    }
}

class CashPayment implements PaymentMethod
{
    public function getName(): string
    {
        return "Cash";
    }

    public function getFee(float $amount): float
    {
        return 0.0;
    }
}

class BankTransfer implements PaymentMethod
{
    public function __construct(private string $bankName)
    {
    }

    public function getName(): string
    {
        return $this->bankName . " Bank Transfer";
    }

    public function getFee(float $amount): float
    {
        return 3.50;
    }
}

function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return sprintf(
        "Amount: GHS %.2f | Method: %s | Fee: GHS %.2f | Total: GHS %.2f",
        $amount,
        $method->getName(),
        $fee,
        $total
    );
}

$payments = [
    new MobileMoney(Network::MTN, '0241234567'),
    new CardPayment('1234567812345678'),
    new CashPayment(),
    new BankTransfer('GCB'),
];

$totalFees = 0.0;

foreach ($payments as $payment) {
    echo checkout($payment, 200.00) . PHP_EOL;
    $totalFees += $payment->getFee(200.00);
}

echo PHP_EOL . "Total of all fees: GHS " . number_format($totalFees, 2) . PHP_EOL;

echo PHP_EOL . "Testing invalid mobile money number:" . PHP_EOL;
try {
    $invalidPayment = new MobileMoney(Network::MTN, '241234567');
} catch (InvalidArgumentException $error) {
    echo "Caught: " . $error->getMessage() . PHP_EOL;
}
