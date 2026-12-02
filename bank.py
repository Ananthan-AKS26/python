class BankAccount:
    
    def __init__(self, account_number, name, account_type, balance=0.0):
        self.account_number = account_number
        self.name = name
        self.account_type = account_type
        self.balance = balance


    def deposit(self, amount):
        if amount > 0:
            self.balance += amount
            print(f"Deposited ₹{amount:.2f}. New balance: ₹{self.balance:.2f}")
        else:
            print("Deposit amount must be positive.")

    
    def withdraw(self, amount):
        if amount <= 0:
            print("Withdrawal amount must be positive.")
        elif amount > self.balance:
            print("Insufficient funds! Withdrawal cancelled.")
        else:
            self.balance -= amount
            print(f"Withdrew ₹{amount:.2f}. Remaining balance: ₹{self.balance:.2f}")

    def display_details(self):
        print("\n--- Account Summary ---")
        print(f"Account Number : {self.account_number}")
        print(f"Account Holder : {self.name}")
        print(f"Account Type   : {self.account_type}")
        print(f"Current Balance: ₹{self.balance:.2f}\n")


if __name__ == "__main__":
    account1 = BankAccount("100123456", "Ananthan", "Savings", 500000.0)
    
    
    account1.display_details()
    account1.deposit(1500.0)
    account1.withdraw(2000.0)
    account1.withdraw(10000.0)  

    account1.display_details()
