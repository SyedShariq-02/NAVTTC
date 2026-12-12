password = "abcd"
amount = 1000
user = input("Enter password: ")
if user == password:
    print("Correct password")
    command = input("If you want to withdraw type 'w' or if you want to deposit type 'd': ")
    if command == 'w':
        withdraw_amount = int(input("Enter amount to withdraw: "))
        if withdraw_amount > amount:
            print("Insufficient funds")
        else:
            amount -= withdraw_amount
            print(f"Withdrawn {withdraw_amount}. Remaining balance: {amount}")
    elif command == 'd':
        deposit_amount = int(input("Enter amount to deposit: "))
        amount += deposit_amount
        print(f"Deposited {deposit_amount}. New balance: {amount}")

    else :
        print("Invalid command")

else:
    print("Incorrect password")