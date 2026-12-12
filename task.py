list = []
for i in range(5):
    value = input("Enter name: ")
    list.append({"name": value})

for i in range(3):
    value = int(input("Enter age: "))
    list.insert(0, {"age": value})

for i in range(2):
    value = float(input("Enter decimal value: "))
    list.append({"decimal": value})

print("Original List:")
print(list)

first_item = list[0]
position = list.index(first_item)
print(f"\nPosition of first element: {position}")

#Remove item.
removed_item = list.pop(0)  # Remove the first item (age)
print("\nList after removing the first item:")      
print(list)

list.remove(first_item)
print(f"Removed element using remove(): {first_item}")

#Restore Original List
list.insert(position, removed_item)
print("\nFinal list after restoring removed element:")
print(list)





