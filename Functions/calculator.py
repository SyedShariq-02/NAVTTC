def calculator(num_1, num_2, operator):
  if operator == "+":
    result = num_1 + num_2
  elif operator == "-":
    result = num_1 - num_2
  elif operator == "*":
    result = num_1 * num_2
  elif operator == "/":
    if num_2 != 0:
        result = num_1 / num_2
    else:
        result = "Error! Division by zero"
  else:
    result = "Invalid operator"

  return result

num_1 = int(input("Enter the first number: "))
num_2 = int(input("Enter the second number: "))
operator = input("Enter the operator (+, -, *, /): ")

result = calculator(num_1, num_2, operator)
print(f"Result: {result}")