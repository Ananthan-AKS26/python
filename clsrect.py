class Rectangle:
    def __init__(self, length, width):
        self.__length = length
        self.__width = width

    def area(self):
        return self.__length * self.__width

    def __lt__(self, other):
        return self.area() < other.area()

l1 = float(input("Enter length of rectangle 1: "))
w1 = float(input("Enter width of rectangle 1: "))
r1 = Rectangle(l1, w1)
l2 = float(input("Enter length of rectangle 2: "))
w2 = float(input("Enter width of rectangle 2: "))
r2 = Rectangle(l2, w2)

if r1 < r2:
    print("Area of rectangle 1 is less than rectangle 2:")
else:
    print("Area of rectangle 1 is not less than rectangle 2:")
