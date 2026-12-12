def display(first_name, last_name):
    print(f"first name: {first_name}")
    print(f"last name: {last_name}")
    full_name = first_name + " " + last_name
    

    return full_name

first_name = input("Enter your first name: ")
last_name = input("Enter your last name: ")
full_name = display(first_name, last_name)
print(f"Full name: {full_name}") 


