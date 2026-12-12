password = "abcd"
amount = 1000
attempts = 0
max_attempts = 3

# Password checking
while attempts < max_attempts:
    user = input("Enter password: ")
    if user == password:
        print("Correct password\n")
        
        # Transaction loop
        while True:
            print("\n--- ATM Menu ---")
            print("1. Withdraw")
            print("2. Deposit")
            print("3. Check Balance")
            print("4. Exit")
            
            choice = input("Enter your choice: ")

            if choice == '1':
                withdraw_amount = int(input("Enter amount to withdraw: "))
                
                if withdraw_amount % 500 != 0:
                    print("Amount must be in multiples of 500")
                elif withdraw_amount > amount:
                    print("Insufficient funds")
                else:
                    amount -= withdraw_amount
                    print(f"Withdrawn {withdraw_amount}. Remaining balance: {amount}")

            elif choice == '2':
                deposit_amount = int(input("Enter amount to deposit: "))
                amount += deposit_amount
                print(f"Deposited {deposit_amount}. New balance: {amount}")

            elif choice == '3':
                print(f"Current balance: {amount}")

            elif choice == '4':
                print("Thank you for using ATM")
                break

            else:
                print("Invalid choice, try again")

        break  # Exit after successful session

    else:
        attempts += 1
        print(f"Incorrect password. Attempts left: {max_attempts - attempts}")

# Block account
if attempts == max_attempts:
    print("Account blocked due to 3 incorrect attempts")