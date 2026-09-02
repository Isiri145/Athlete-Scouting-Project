DROP TABLE RecruitmentDecision;
DROP TABLE ReportObservation;
DROP TABLE Participates;
DROP TABLE ScoutingAssignment;
DROP TABLE ScoutingReport;
DROP TABLE Scout;
DROP TABLE Trial;
DROP TABLE Club;
DROP TABLE Certification;
DROP TABLE Player;
DROP TABLE Match;
DROP TABLE Venue;
ALTER SESSION SET NLS_DATE_FORMAT = 'YYYY-MM-DD';

/* 11. */
CREATE TABLE Venue (
	venueID	char(4)	PRIMARY KEY,
	location	VARCHAR(50)
);

INSERT INTO Venue VALUES ('V001', 'Stadium1');
INSERT INTO Venue VALUES ('V002', 'Stadium2');
INSERT INTO Venue VALUES ('V003', 'Stadium3');
INSERT INTO Venue VALUES ('V004', 'Stadium4');
INSERT INTO Venue VALUES ('V005', 'Stadium5');

/* 2. */
CREATE TABLE Match (
	matchID		char(4)	PRIMARY KEY,
	matchDate		date, 
	opposingTeamScore	int,
	scoutTeamScore	int
);

INSERT INTO Match VALUES ('M001', '2026-01-20', 2, 3);
INSERT INTO Match VALUES ('M002', '2026-02-14', 1, 1);
INSERT INTO Match VALUES ('M003', '2026-03-08', 0, 2);
INSERT INTO Match VALUES ('M004', '2026-04-19', 2, 1);
INSERT INTO Match VALUES ('M005', '2026-05-11', 3, 3);

/* 4. */
CREATE TABLE Player (
	personID		char(4)	PRIMARY KEY,
	firstName		VARCHAR(30),
	lastName		VARCHAR(30),
	DOB		date,
	dominantFoot		VARCHAR(15),
	position		VARCHAR(20),
	nationality		VARCHAR(50)
);

INSERT INTO Player VALUES ('P001', 'Sam', 'Dave', '2000-11-02', 'Left', 'Left Back', 'Canadian');
INSERT INTO Player VALUES ('P002', 'Jona', 'David', '2000-01-14', 'Right', 'Forward', 'Canadian');
INSERT INTO Player VALUES ('P003', 'Tim', 'Buch', '1999-02-08', 'Right', 'Winger', 'Canadian');
INSERT INTO Player VALUES ('P004', 'Steph', 'Millar', '1996-12-21', 'Right', 'Midfielder', 'Canadian');
INSERT INTO Player VALUES ('P005', 'Tom', 'Kone', '2002-06-06', 'Right', 'Midfielder', 'Canadian');

/* 12. */
CREATE TABLE Certification (
	certificateCode		char(6)	PRIMARY KEY,
	certificateName		VARCHAR(40)
);

INSERT INTO Certification VALUES ('CERT01', 'Certificate 1');
INSERT INTO Certification VALUES ('CERT02', 'Certificate 2');
INSERT INTO Certification VALUES ('CERT03', 'Certificate 3');
INSERT INTO Certification VALUES ('CERT04', 'Certificate 4');
INSERT INTO Certification VALUES ('CERT05', 'Certificate 5');

/* 8. */
CREATE TABLE Club (
	city		VARCHAR(30),
	country		VARCHAR(30),
	clubName		VARCHAR(50),
	yearFounded		int,
	professionalLevel	VARCHAR(30),
	ownershipType		VARCHAR(40),
	PRIMARY KEY (city, country, clubName)
);

INSERT INTO Club VALUES ('Toronto', 'Canada', 'Club 1', 1977, 'U1 SPORTS', 'Public University');
INSERT INTO Club VALUES ('Vancouver', 'Canada', 'Club 2', 1915, 'U2 SPORTS', 'Public University');
INSERT INTO Club VALUES ('Waterloo', 'Canada', 'Club 3', 2000, 'U3 SPORTS', 'Public University');
INSERT INTO Club VALUES ('Vancouver', 'Canada', 'Club 4', 1975, 'U4 SPORTS', 'Public University');
INSERT INTO Club VALUES ('Vancouver', 'Canada', 'Club 5', 1975, 'U5 SPORTS', 'Public University');

/* 1. */
CREATE TABLE Trial (
	trialID		char(4)	PRIMARY KEY,
	trialDate		date,
	trialOutcome		int,
	status		varchar(30),
	venueID		char(4)	NOT NULL,
	FOREIGN KEY (venueID) REFERENCES Venue(venueID)
);

INSERT INTO Trial VALUES ('T001', '2026-01-15', 1, 'Completed', 'V001');
INSERT INTO Trial VALUES ('T002', '2026-02-10', 0, 'Completed', 'V002');
INSERT INTO Trial VALUES ('T003', '2026-03-05', 1, 'Scheduled', 'V003');
INSERT INTO Trial VALUES ('T004', '2026-04-12', 0, 'TBD', 'V004');
INSERT INTO Trial VALUES ('T005', '2026-04-20', 1, 'Completed', 'V005');

/* 5. */
CREATE TABLE Scout (
	personID		char(4)	PRIMARY KEY,
	firstName		VARCHAR(30),
	lastName		VARCHAR(30),
	DOB		date,
	experience		int,
	certificateCode		char(6),
	specialization		VARCHAR(40),
	region		VARCHAR(40),
	FOREIGN KEY (certificateCode) REFERENCES Certification(certificateCode)
);

INSERT INTO Scout VALUES ('S001', 'Ben', 'David', '2005-04-12', 5, 'CERT01', 'Defense', 'North America');
INSERT INTO Scout VALUES ('S002', 'Bill', 'Johnson', '2005-04-12', 3, 'CERT01', 'Goal Keeping', 'South America');
INSERT INTO Scout VALUES ('S003', 'Tom', 'Davis', '2005-04-12', 6, 'CERT03', 'Goal Keeping', 'North America');
INSERT INTO Scout VALUES ('S004', 'Benny', 'Edwards', '2005-04-12', 5, 'CERT02', 'Defense', 'North America');
INSERT INTO Scout VALUES ('S005', 'Bob', 'Davidson', '2005-04-12', 5, 'CERT01', 'Defense', 'North America');

/* 3. */
CREATE TABLE ScoutingReport (
	reportID		char(4)	PRIMARY KEY, 
	reportRating		int,
	followUpNeeded	VARCHAR(10),
	reportDate		date,
	matchID		char(4)	NOT NULL,
	playerID		char(4)	NOT NULL,
	scoutID		char(4)	NOT NULL,
	trialID		char(4),
	FOREIGN KEY (matchID) REFERENCES Match(matchID),
	FOREIGN KEY (playerID) REFERENCES Player(personID),
	FOREIGN KEY (scoutID) REFERENCES Scout(personID),
	FOREIGN KEY (trialID) REFERENCES Trial(trialID),
	CONSTRAINT ScoutingReportUniqueSet UNIQUE (matchID, playerID, scoutID)
);

INSERT INTO ScoutingReport VALUES ('R001', 9, 'Yes', '2025-01-11', 'M001', 'P001', 'S001', 'T001');
INSERT INTO ScoutingReport VALUES ('R002', 5, 'Yes', '2025-01-18', 'M002', 'P002', 'S002', 'T002');
INSERT INTO ScoutingReport VALUES ('R003', 6, 'No', '2025-02-02', 'M003', 'P003', 'S003', 'T003');
INSERT INTO ScoutingReport VALUES ('R004', 9, 'Yes', '2025-02-15', 'M004', 'P004', 'S004', 'T004');
INSERT INTO ScoutingReport VALUES ('R005', 7, 'No', '2025-03-02', 'M005', 'P005', 'S005', 'T005'); 

/* 9. */
CREATE TABLE ScoutingAssignment (
	assignmentID		char(4)	PRIMARY KEY,
	dateAssigned		date,
	targetPosition		VARCHAR(30),
	status		VARCHAR(20),
	clubName		VARCHAR(50)	NOT NULL,
	country		VARCHAR(30)	NOT NULL,
	city		VARCHAR(30)	NOT NULL,
	scoutID		char(4)	NOT NULL,
	FOREIGN KEY (city, country, clubName) REFERENCES Club(city, country, clubName),
	FOREIGN KEY (scoutID) REFERENCES Scout(personID)
);

INSERT INTO ScoutingAssignment VALUES ('A100', '2024-12-01', 'Left Back', 'Active', 'Club 1', 'Canada', 'Toronto', 'S001');
INSERT INTO ScoutingAssignment VALUES ('A200', '2024-11-10', 'Left Back', 'Active', 'Club 2', 'Canada', 'Vancouver', 'S002');
INSERT INTO ScoutingAssignment VALUES ('A300', '2023-02-03', 'Forward', 'Active', 'Club 3', 'Canada', 'Waterloo', 'S003');
INSERT INTO ScoutingAssignment VALUES ('A400', '2024-10-23', 'Midfield', 'Active', 'Club 4', 'Canada', 'Vancouver', 'S004');
INSERT INTO ScoutingAssignment VALUES ('A500', '2025-12-11', 'Midfield', 'Active', 'Club 5', 'Canada', 'Vancouver', 'S005');

/* 10. */
CREATE TABLE Participates (
	trialID	char(4),
	personID	char(4),
	PRIMARY KEY (trialID, personID),
	FOREIGN KEY (trialID) REFERENCES Trial(trialID),
	FOREIGN KEY (personID) REFERENCES Player(personID)
);

INSERT INTO Participates VALUES ('T001', 'P001');
INSERT INTO Participates VALUES ('T002', 'P002');
INSERT INTO Participates VALUES ('T003', 'P003');
INSERT INTO Participates VALUES ('T004', 'P004');
INSERT INTO Participates VALUES ('T005', 'P005');

/* 6. */
CREATE TABLE ReportObservation (
	observationNum	int,
	reportID		char(4)	NOT NULL,
	matchMinute		int,
	observationType	VARCHAR(20),
	description		VARCHAR(100),
	PRIMARY KEY (reportID, observationNum),
	FOREIGN KEY (reportID) REFERENCES ScoutingReport(reportID) ON DELETE CASCADE
);

INSERT INTO ReportObservation VALUES (1, 'R001', 14, 'Sprint', 'Improvement needed');
INSERT INTO ReportObservation VALUES (2, 'R002', 44, 'Shot', 'Shot saved by a keeper');
INSERT INTO ReportObservation VALUES (3, 'R003', 15, 'Sprint', 'Improvement needed');
INSERT INTO ReportObservation VALUES (4, 'R004', 24, 'Goal', 'Scored unexpectedly');
INSERT INTO ReportObservation VALUES (5, 'R005', 14, 'Sprint', 'Improvement needed');

/* 7. */
CREATE TABLE RecruitmentDecision (
	decisionID		char(4)	PRIMARY KEY,
	recruitmentOutcome	VARCHAR(20),
	priorityLevel		VARCHAR(20),
	decisionDate		date,
	clubName		VARCHAR(50)	NOT NULL,
	country		VARCHAR(30)	NOT NULL,
	city		VARCHAR(30)	NOT NULL,
	trialID		char(4)	NOT NULL,
	personID		char(4)	NOT NULL,
	FOREIGN KEY (city, country, clubName) REFERENCES Club(city, country, clubName),
	FOREIGN KEY (trialID) REFERENCES Trial(trialID),
	FOREIGN KEY (personID) REFERENCES Player(personID),
	CONSTRAINT RecruitmentDecisionUniqueSet UNIQUE (trialID, personID)
);

INSERT INTO RecruitmentDecision VALUES ('D001', 'Signed', 'High', '2025-01-25', 'Club 1', 'Canada', 'Toronto', 'T001', 'P001');
INSERT INTO RecruitmentDecision VALUES ('D002', 'Rejected', 'Low', '2025-01-05', 'Club 2', 'Canada', 'Vancouver', 'T002', 'P002');
INSERT INTO RecruitmentDecision VALUES ('D003', 'Signed', 'High', '2025-02-20', 'Club 3', 'Canada', 'Waterloo', 'T003', 'P003');
INSERT INTO RecruitmentDecision VALUES ('D004', 'Rejected', 'High', '2025-01-25', 'Club 4', 'Canada', 'Vancouver', 'T001', 'P004');
INSERT INTO RecruitmentDecision VALUES ('D005', 'Signed', 'High', '2025-01-25', 'Club 5', 'Canada', 'Vancouver', 'T004', 'P005');
