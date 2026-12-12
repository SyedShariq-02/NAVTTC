class ShoppingCart:
    
    tax_rate = 0.10   # Class Variable (10% tax)

    def __init__(self):
        self.items = []   # List to store (item_name, price, quantity)

    # Method to add item
    def add_item(self, name, price, quantity):
        if price > 0 and quantity > 0:
            self.items.append((name, price, quantity))
            print(f"{name} added to cart.")
        else:
            print("Invalid price or quantity!")

    # Method to calculate total price (before tax)
    def calculate_total(self):
        total = 0
        for item in self.items:
            total += item[1] * item[2]
        return total

    # Method to calculate tax
    def calculate_tax(self):
        return self.calculate_total() * ShoppingCart.tax_rate

    # Method to generate final bill
    def generate_bill(self):
        total = self.calculate_total()
        tax = self.calculate_tax()
        final_amount = total + tax

        print("\n----- BILL SUMMARY -----")
        for item in self.items:
            print(f"{item[0]} - {item[2]} x {item[1]} = {item[2] * item[1]}")
        
        print("------------------------")
        print("Subtotal:", total)
        print("Tax (10%):", tax)
        print("Final Amount:", final_amount)

cart1 = ShoppingCart()

cart1.add_item("Laptop", 50000, 1)
cart1.add_item("Mouse", 1000, 2)

cart1.generate_bill()