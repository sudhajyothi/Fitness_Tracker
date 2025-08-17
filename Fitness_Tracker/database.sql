-- Table-1 Users Table
CREATE TABLE Users (
    UserID INT PRIMARY KEY,
    Username VARCHAR(50),
    Email VARCHAR(100),
    Age INT,
    Gender VARCHAR(10),
    Height_cm FLOAT,
    Weight_Kg FLOAT,
    ActivityLevel VARCHAR(20)
);

-- Table-2 Weight Tracking
CREATE TABLE WeightTracking (
    TrackingID INT PRIMARY KEY,
    UserID INT,
    LogDate DATE,
    Weight_Kg FLOAT,
    FOREIGN KEY (UserID) REFERENCES Users(UserID)
);

-- Table-3 Workouts
CREATE TABLE Workouts (
    WorkoutID INT PRIMARY KEY,
    UserID INT,
    WorkoutDate DATE,
    WorkoutType VARCHAR(50),
    DurationMinutes INT,
    CaloriesBurned INT,
    Distance FLOAT,
    FOREIGN KEY (UserID) REFERENCES Users(UserID)
);

-- Table-4 Nutrition
CREATE TABLE Nutrition (
    NutritionID INT PRIMARY KEY,
    UserID INT,
    LogDate DATE,
    MealType VARCHAR(50),
    FoodItem VARCHAR(100),
    CaloriesConsumed INT,
    Protein FLOAT,
    Carbohydrates FLOAT,
    Fat FLOAT,
    FOREIGN KEY (UserID) REFERENCES Users(UserID)
);

-- Table-5 Goals
CREATE TABLE Goals (
    GoalID INT PRIMARY KEY,
    UserID INT,
    GoalType VARCHAR(50),
    TargetValue FLOAT,
    StartDate DATE,
    EndDate DATE,
    Achieved BOOLEAN,
    FOREIGN KEY (UserID) REFERENCES Users(UserID)
);

-- Table-6 Body Measurements
CREATE TABLE BodyMeasurements (
    MeasurementID INT PRIMARY KEY,
    UserID INT,
    DateMeasured DATE,
    Weight_Kg FLOAT,
    Height_cm FLOAT,
    GoalWeight FLOAT,
    FOREIGN KEY (UserID) REFERENCES Users(UserID)
);

-- Table-7 User Activities
CREATE TABLE UserActivities (
    ActivityID INT PRIMARY KEY,
    UserID INT,
    ActivityDate DATE,
    ActivityType VARCHAR(50),
    AmountConsumed FLOAT,
    FOREIGN KEY (UserID) REFERENCES Users(UserID)
);