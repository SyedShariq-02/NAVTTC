class Student:
    
    # Constructor
    def __init__(self, name, roll_no, marks):
        self.name = name
        self.roll_no = roll_no
        self.__marks = marks   # Private variable
        self.__total = 0
        self.__average = 0
        self.__grade = ""

    # Method to calculate total and average
    def calculate_result(self):
        self.__total = sum(self.__marks)
        self.__average = self.__total / len(self.__marks)
        self.__assign_grade()

    # Private method to assign grade
    def __assign_grade(self):
        if self.__average >= 90:
            self.__grade = "A+"
        elif self.__average >= 80:
            self.__grade = "A"
        elif self.__average >= 70:
            self.__grade = "B"
        elif self.__average >= 60:
            self.__grade = "C"
        elif self.__average >= 50:
            self.__grade = "D"
        else:
            self.__grade = "F"

    # Method to display result
    def display_result(self):
        print("Student Name:", self.name)
        print("Roll Number:", self.roll_no)
        print("Marks:", self.__marks)
        print("Total:", self.__total)
        print("Average:", self.__average)
        print("Grade:", self.__grade)

marks_list = [85, 90, 78, 88, 92]

student1 = Student("Captain", 101, marks_list)

student1.calculate_result()
student1.display_result()