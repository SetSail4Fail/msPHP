<?php
    class BankAccount {
        private $accountNumber;
        private $accountBalance = 0;
        private $reqAccNumLength = 16;

        public function __construct($accountNumber, $accountBalance) {
            if (strlen($accountNumber) != $this->reqAccNumLength) {
                throw new InvalidArgumentException("Номер счета должен содержать $this->reqAccNumLength цифр.");
            }

            if (!ctype_digit($accountNumber)){
                throw new InvalidArgumentException("Номер счета должен содержать только циферки.");
            }

            $this->accountNumber = $accountNumber;
            $this->accountBalance = $accountBalance;
        }

        public function getBalance() {
            return $this->accountBalance;
        }

        public function getAccountNumber() {
            return $this->accountNumber;
        }

        public function deposit($amount) {
            if ($amount > 0) {
                $this->accountBalance += $amount;
                return true;
            }
            return false;
        }

        public function withdraw($amount) {
            if ($amount >0 && $amount <= $this->accountBalance) {
                $this->accountBalance -= $amount;
                return true;
            }
            return false;
        }
    }

    $account = new BankAccount('1234123412341234', 1000);
    echo $account->getBalance();
?>