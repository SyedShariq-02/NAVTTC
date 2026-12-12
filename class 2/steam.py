import streamlit as st

# Title
st.title(" Calculator")

# Inputs
num1 = st.number_input("Enter first number")
num2 = st.number_input("Enter second number")
operator = st.text_input("Enter operator (+, -, *, /)")

# Initialize result
result = None

# Calculation
if operator == "+":
    result = num1 + num2
elif operator == "-":
    result = num1 - num2
elif operator == "*":
    result = num1 * num2
elif operator == "/":
    if num2 != 0:
        result = num1 / num2
    else:
        result = "Error! Division by zero"
elif operator != "":
    result = "Invalid operator"

# Show result
if result is not None:
    st.write(f"Result: {result}")