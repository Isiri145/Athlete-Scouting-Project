<!-- Test Oracle file for UBC CPSC304
  Created by Jiemin Zhang
  Modified by Simona Radu
  Modified by Jessica Wong (2018-06-22)
  Modified by Jason Hall (23-09-20)
  This file shows the very basics of how to execute PHP commands on Oracle.
  Specifically, it will drop a table, create a table, insert values update
  values, and then query for values
  IF YOU HAVE A TABLE CALLED "demoTable" IT WILL BE DESTROYED

  The script assumes you already have a server set up All OCI commands are
  commands to the Oracle libraries. To get the file to work, you must place it
  somewhere where your Apache server can run it, and you must rename it to have
  a ".php" extension. You must also change the username and password on the
  oci_connect below to be your ORACLE username and password
-->

<?php
// The preceding tag tells the web server to parse the following text as PHP
// rather than HTML (the default)

// The following 3 lines allow PHP errors to be displayed along with the page
// content. Delete or comment out this block when it's no longer needed.
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Set some parameters

// Database access configuration
$config["dbuser"] = "ora_CWL";			// change "cwl" to your own CWL
$config["dbpassword"] = "aSTUDENTNUM";	// change to 'a' + your student number
$config["dbserver"] = "dbhost.students.cs.ubc.ca:1522/stu";
$db_conn = NULL;	// login credentials are used in connectToDB()

$success = true;	// keep track of errors so page redirects only if there are no errors

$show_debug_alert_messages = False; // show which methods are being triggered (see debugAlertMessage())

// The next tag tells the web server to stop parsing the text as PHP. Use the
// pair of tags wherever the content switches to PHP
    ?>
    <html>

        <head>
            <title>
                CPSC304 Team22 Athletic Scouting Database
            </title>
            <style>
                body{
                    font-family: Arial, sans-seriff;
                    margin: 20px;
                }
                nav a {
                    margin-right: 12px;
                }
                header {
                    font-size: 22px;
                    font-weight: bold;
                    margin-bottom: 10px;
                }
                section {
                    border: 1px solid #999;
                    padding: 12px 16px; 
                    margin-bottom: 20px;
                }
                h2 {
                    margin-top: 0;
                    border-bottom: 1px solid #999;
                    padding-bottom: 6px;
                }
                table {
                    border-collapse: collapse;
                    margin-top: 10px;
                }
                th, td {
                    border: 1px solid #999;
                    padding: 4px 8px;
                }
                </style>
        </head>


        <body>
            <header>
            Athletic Scouting Database
            </header>

            <nav>
            <a href="#home">Home</a>
            <a href="#records">Records</a>
            <a href="#operations">Database Operations</a>            
            <a href="#queries">Queries</a>
            <a href="#advanced">Advanced Queries</a>
            </nav>

            <main>

                <section id="home">
                    <h2>Home</h2>
                    <p>
                        Stores players, scouts, scouting reports, trials, clubs,
                        and various recruitment information.
                    </p>

                    <h3>Database Connection</h3>

                    <form method="POST" action="team22-oracle.php">
                        <input type="hidden" name="testConnectionRequest">
                        <input type="submit" name="testConnectionSubmit" value="Test Database Connection">
                    </form>
                </section>

                <section id="records">
                    <h2>Records</h2>
                    <p>Click to view various tables storing database information</p>

                    <form method="POST" action="team22-oracle.php">
                        <input type="hidden" name="viewTableRequest" value="1">
                        <input type="submit" name="viewTable" value="Player">
                        <input type="submit" name="viewTable" value="Scout">
                        <input type="submit" name="viewTable" value="ScoutingReport">
                        <input type="submit" name="viewTable" value="Club">
                        <input type="submit" name="viewTable" value="Match">
                        <input type="submit" name="viewTable" value="Trial">
                        <input type="submit" name="viewTable" value="ScoutingAssignment">
                        <input type="submit" name="viewTable" value="RecruitmentDecision">
						<input type="submit" name="viewTable" value="ReportObservation">
                    </form>
                </section>

                <section id="operations">
                    <h2>Database Operations</h2>
                    <h3>Insert New Scouting Report</h3>
					<form method="POST" action="team22-oracle.php#operations">
						<input type="hidden" name="insertRequest" value="1">
						ReportID: <input type="text" name="insReportID" maxlength="4"><br>
                        Rating: <input type="text" name="insRating"><br>
						Follow Up: <select name="insFollowUp">
							<option value="Yes">Yes</option>
							<option value="No">No</option>
						</select><br>
						ReportDate: <input type="date" name="insReportDate"><br>
                        MatchID: <input type="text" name="insMatchID" maxlength="4"><br>
                        PlayerID: <input type="text" name="insPlayerID" maxlength="4"><br>
                        ScoutID: <input type="text" name="insScoutID" maxlength="4"><br>
						TrialID (Optional): <input type="text" name="insTrialID" maxlength="4"><br>
						<input type="submit" name="insertSubmit" value="Insert Report">
					</form>

					<h3>Update Scout</h3>
					<?php renderUpdateForm(); ?>
					Updated table would appear at the bottom of the page<br><br>
					<form method="POST" action="team22-oracle.php#operations">
						<input type="hidden" name="updateRequest" value="1">
						ScoutID (Required): <input type="text" name="updScoutID" maxlength="4"><br>
						First Name: <input type="text" name="updFirstName"> <br>
						Last Name: <input type="text" name="updLastName"> <br>
						Experience: <input type="text" name="updExperience"><br>
						Certificate Code: <input type="text" name="updCertificateCode" maxlength="6"><br>
						Specialization: <input type="text" name="updSpecialization"><br>
						Region: <input type="text" name="updRegion"><br><br>
						<input type="submit" name="updateSubmit" value="Update Scout Table">
					</form>

					<h3>Delete Scouting Report</h3>
					<form method="POST" action="team22-oracle.php#operations">
						<input type="hidden" name="deleteRequest" value="1">
						<input type="text" name="delReportID" maxlength="4"> Report ID to delete<br>
						<input type="submit" name="deleteSubmit" value="Delete Report">
					</form>

                </section>

                <section id="queries">
                    <h2>Database Queries</h2>
                    <p>Search database information</p>

                    <h3>Selection on Player Relation</h3>
                    <p>Multiple conditions are connected with AND / OR statements</p>
                    <?php 
                    renderSelectionForm(); 
                    ?>
                    

                    <h3>Projection on Scout Relation</h3>
                    <p>Choose which attribute(s) you would like to display:</p>
                    <form method="POST" action="team22-oracle.php">
                        <input type="hidden" name="projectionRequest" value="1">
                        <input type="checkbox" name="projCols[]" value="personID"> personID
                        <input type="checkbox" name="projCols[]" value="firstName"> firstName
                        <input type="checkbox" name="projCols[]" value="lastName"> lastName
                        <input type="checkbox" name="projCols[]" value="DOB"> DOB
                        <input type="checkbox" name="projCols[]" value="experience"> experience
                        <input type="checkbox" name="projCols[]" value="certificateCode"> certificateCode
                        <input type="checkbox" name="projCols[]" value="specialization"> specialization
                        <input type="checkbox" name="projCols[]" value="region"> region
                        <br>
                        <input type="submit" name="projectionSubmit" value="Run Projection">
                    </form>

                    <h3>Join on Trial and Venue Relations</h3>
                    <p>Display trials at their respective venues. Filtering is available by trial status.</p>
                    <form method="POST" action="team22-oracle.php#queries">
                        <input type="hidden" name="projectionRequest" value="1">
                        Status:
                        <select name="joinStatus">
                            <option value="Completed">Completed</option>
                            <option value="Scheduled">Scheduled</option>
                            <option value="TBD">TBD</option>
                        </select>
                        <input type="submit" name="joinSubmit" value="Run Join">
                    </form>
                </section>

                <section id="advanced">
                    <h2>Advanced Database Queries</h2>
                    <p>Run advanced database queries</p>

                    <h3>Aggregation with GROUP BY</h3>
					<p>Count the number of players at each position.</p>

					<form method="POST" action="team22-oracle.php#advanced">
						<input type="hidden" name="groupByRequest" value="1">
						<input type="submit" name="groupBySubmit" value="Run GROUP BY Query">
					</form>

                    <h3>Aggregation with HAVING</h3>
					<p>Find certifications that are held by at least 2 scouts</p>

					<form method="POST" action="team22-oracle.php#advanced">
						<input type="hidden" name="havingRequest" value="1">
						<input type="submit" name="havingSubmit" value="Run HAVING Query">
					</form>

                    <h3>Nested Aggregation with GROUP BY</h3>
					<p>
						Find scouts whose average scouting report rating is
						greater than the average of all scouts' average ratings.
					</p>

					<form method="POST" action="team22-oracle.php#advanced">
						<input type="hidden" name="nestedAggregationRequest" value="1">
						<input type="submit" name="nestedAggregationSubmit" value="Run Nested Aggregation Query">
					</form>

                    <h3>Division</h3>
					<p>
						Find players who have received a scouting report
						from every scout with the selected specialization.
					</p>

					<form method="POST" action="team22-oracle.php#advanced">

						<label for="divisionSpecialization">
							Scout specialization:
						</label>

						<select name="divisionSpecialization" id="divisionSpecialization">
							<option value="Defense">Defense</option>
							<option value="Goal Keeping">Goal Keeping</option>
						</select>

						<input type="submit"
							name="divisionSubmit"
							value="Run Division Query">
					</form>
                </section>
            </main>

	<?php
	
    // The following code will be parsed as PHP
    
    function testConnection() {
        if (connectToDB()) {
            echo "<p>Database connected successfully.</p>";
            disconnectFromDB();
        } else {
            echo "<p>Database connection failed.</p>";
        }
    }

    function handleViewTableRequest() {
        $table = $_POST['viewTable'];
        $tables = array("Player", "Scout", "ScoutingReport", "Club", 
        "Match", "Trial", "ScoutingAssignment", "RecruitmentDecision", "ReportObservation");

        if (in_array($table, $tables)) {
            $result = executePlainSQL("SELECT * FROM " . $table);
            printResult($result);
        } else {
            echo "<br>Invalid Table.</br>";
        }
        
    }


    // Rubric says it only has to implemented for 1 relation: Chosen relation = Player
    // Note: Did this in php rather than static html to ensure that user has no upper limit for conditions.
    function renderSelectionForm()
	{
		
		if (array_key_exists('selectionAddRow', $_POST)) {
			$attrs = isset($_POST['selAttr']) ? $_POST['selAttr'] : array();
			$ops = isset($_POST['selOp']) ? $_POST['selOp'] : array();
			$vals = isset($_POST['selValue']) ? $_POST['selValue'] : array();
			$conns = isset($_POST['selConn']) ? $_POST['selConn'] : array();
			$numRows = count($attrs) + 1;  
		} else {
			$attrs = array();
			$ops = array();
			$vals = array();
			$conns = array();
			$numRows = 1;
		}


		// Attributes the user may filter Player on, and the allowed operators
		$attrOptions = array("personID", "firstName", "lastName", "DOB", "dominantFoot", "position", "nationality");
		$opOptions = array("=", "!=", ">", "<", ">=", "<=");

		echo '<form method="POST" action="team22-oracle.php#queries">';

		for ($i = 0; $i < $numRows; $i++) {
			echo '<div>';

			// add AND / OR statements between each row besides first one
			if ($i > 0) {
				$currentConn = isset($conns[$i - 1]) ? $conns[$i - 1] : "AND";
				echo '<select name="selConn[]">';
				foreach (array("AND", "OR") as $c) {
					$sel = ($c == $currentConn) ? " selected" : "";
					echo '<option value="' . $c . '"' . $sel . '>' . $c . '</option>';
				}
				echo '</select> ';
			}

			
			$currentAttr = isset($attrs[$i]) ? $attrs[$i] : "";
			echo '<select name="selAttr[]">';
			foreach ($attrOptions as $a) {
				$sel = ($a == $currentAttr) ? " selected" : "";
				echo '<option value="' . $a . '"' . $sel . '>' . $a . '</option>';
			}
			echo '</select> ';

			
			$currentOp = isset($ops[$i]) ? $ops[$i] : "";
			echo '<select name="selOp[]">';
			foreach ($opOptions as $o) {
				$sel = ($o == $currentOp) ? " selected" : "";
				echo '<option value="' . htmlspecialchars($o) . '"' . $sel . '>' . htmlspecialchars($o) . '</option>';
			}
			echo '</select> ';

			$currentVal = isset($vals[$i]) ? $vals[$i] : "";
			echo '<input type="text" name="selValue[]" value="' . htmlspecialchars($currentVal) . '" placeholder="value">';

			echo '</div>';
		}

		echo '<button type="submit" name="selectionAddRow" value="1">+ Add condition</button> ';
		echo '<input type="submit" name="selectionSubmit" value="Run Selection">';
		echo '</form>';
	}

    function handleSelectionRequest()
	{
		global $db_conn;

		$attrs = isset($_POST['selAttr']) ? $_POST['selAttr'] : array();
		$ops = isset($_POST['selOp']) ? $_POST['selOp'] : array();
		$vals = isset($_POST['selValue']) ? $_POST['selValue'] : array();
		$conns = isset($_POST['selConn']) ? $_POST['selConn'] : array();

		

		$where = "";
		$tuple = array();
		$bindCount = 0;

		for ($i = 0; $i < count($attrs); $i++) {
			$attr = $attrs[$i];
			$op = $ops[$i];
			$val = $vals[$i];


            // handle case where user accidentally leaves value blank (skip this row)
            if (trim($val) === "") {
				continue;
			}

			// Add the AND/OR connector before every condition except the first one
			if ($where !== "") {
				$conn = isset($conns[$i - 1]) ? $conns[$i - 1] : "AND";
				$where = $where . " " . $conn . " ";
			}

			$bindName = ":bind" . $bindCount;
			if ($attr === "DOB") {
				$where = $where . "DOB " . $op . " TO_DATE(" . $bindName . ", 'YYYY-MM-DD')";
			} else {
				$where = $where . $attr . " " . $op . " " . $bindName;
			}
			$tuple[$bindName] = $val;  
			$bindCount++;
		}

		if ($where === "") {
			echo "<br>Invalid selection.<br>";
			return;
		}

		$alltuples = array($tuple);
		$result = executeBoundSQL("SELECT * FROM Player WHERE " . $where, $alltuples);
		printResult($result);
	}

	// Rubric says only update operation needs to present table
	function renderUpdateForm()
	{
		global $db_conn;
		if ($db_conn === NULL) {
			connectToDB();
		}
		echo "Current Scout Table:";
		printResult(executePlainSQL("SELECT * FROM Scout ORDER BY personID"));
	}

	function handleDeleteRequest()
	{
		global $db_conn, $success;
		$success = true;
		
		$tuple = array(
			":bind1" => $_POST['delReportID']
		);

		$alltuples = array(
			$tuple
		);

		$statement = executeBoundSQL("DELETE FROM ScoutingReport WHERE reportID=:bind1", $alltuples);
		oci_commit($db_conn);

		if ($success) {
			echo "Deleted ScoutingReport successfully<br>";
			printResult(executePlainSQL("SELECT * FROM ScoutingReport ORDER BY reportID"));
		} else {
			echo "Failed to delete ScoutingReport";
		}
	}

	// Aggregation with GROUP BY (player table)
	function handleGroupByRequest()
	{
		global $db_conn;
		//used 'AS playerCount' to name the output column 'playerCount'
		$result = executePlainSQL(
		    "SELECT position, COUNT(*) AS playerCount 
			FROM Player
			GROUP BY position"
		);

		printResult($result);
	}
	//Aggregate wit having (player table)
	function handleHavingRequest()
	{
		global $db_conn;

		$result = executePlainSQL(
			"SELECT certificateCode, COUNT(*) AS scoutCount
			FROM Scout
			GROUP BY certificateCode
			HAVING COUNT(*) >= 2"
		);


		printResult($result);
	}
	//Nested aggregation with group by (scouting report table)
	function handleNestedAggregationRequest()
	{
		global $db_conn;

		$result = executePlainSQL(
			"SELECT scoutID, AVG(reportRating) AS avgRating
			FROM ScoutingReport
			GROUP BY scoutID
			HAVING AVG(reportRating) > (
				SELECT AVG(avgRating)
				FROM (
					SELECT scoutID, AVG(reportRating) AS avgRating
					FROM ScoutingReport
					GROUP BY scoutID
				)
			)"
		);

		printResult($result);
	}
	//Division
	function handleDivisionRequest()
	{
		global $db_conn;

		$specialization = $_POST['divisionSpecialization'];

		$allowedSpecializations = array(
			"Defense",
			"Goal Keeping"
		);

		if (!in_array($specialization, $allowedSpecializations)) {
			echo "<br>Invalid specialization.<br>";
			return;
		}

		$tuple = array(
			":specialization" => $specialization
		);

		$alltuples = array($tuple);

		$result = executeBoundSQL(
			"SELECT P.personID, P.firstName, P.lastName
			FROM Player P
			WHERE NOT EXISTS (
				SELECT S.personID
				FROM Scout S
				WHERE S.specialization = :specialization
				AND NOT EXISTS (
					SELECT R.reportID
					FROM ScoutingReport R
					WHERE R.playerID = P.personID
					AND R.scoutID = S.personID
				)
			)",
			$alltuples
		);

		printResult($result);
	}

    // Rubric says it only has to implemented for 1 relation: Chosen relation = Scout
    function handleProjectionRequest() {    

        $cols = isset($_POST['projCols']) ? $_POST['projCols'] : array();

        $colList = "";
        foreach($cols as $col) {
            if($colList != "") {
                $colList = $colList . ", ";
            }
            $colList = $colList . $col;
        }

        if ($colList == "") {
            echo "<br>Select at least one attribute to display.</br>";
            return;
        }

        $result = executePlainSQL("SELECT " . $colList . " FROM Scout");
        printResult($result);
    }

	function handleInsertRequest()
	{
		global $db_conn, $success;
		$success = true;

		//Getting the values from user and insert data into the table

		$tuple = array(
			":bind1" => $_POST['insReportID'],
			":bind2" => $_POST['insRating'],
			":bind3" => $_POST['insFollowUp'],
			":bind4" => $_POST['insReportDate'],
			":bind5" => $_POST['insMatchID'],
			":bind6" => $_POST['insPlayerID'],
			":bind7" => $_POST['insScoutID'],
			":bind8" => $_POST['insTrialID']
		);

		$alltuples = array($tuple);

		executeBoundSQL("insert into ScoutingReport values (:bind1, :bind2, :bind3, TO_DATE(:bind4,'YYYY-MM-DD'), :bind5, :bind6, :bind7, :bind8)", $alltuples);
		oci_commit($db_conn);

		if ($success) {
			echo "<br>Inserted ScoutingReport successfully<br>";
			printResult(executePlainSQL("SELECT * FROM ScoutingReport ORDER BY reportID"));
		} else {
			echo "<br>Failed to insert ScoutingReport. Match, Player, Scout and Trial IDs must all exist and used in a unique combination<br>";
		}
	}

	function handleUpdateRequest()
	{
		global $db_conn, $success;
		$success = true;

		$id = $_POST['updScoutID'];

		//Collects status quo
		$tuple = array(":bind1" => $id);
		$alltuples = array($tuple);
		$result = executeBoundSQL("SELECT * FROM Scout WHERE personID = :bind1", $alltuples);
		$row = oci_fetch_array($result, OCI_ASSOC);

		if (!$row) {
			echo "<br>No scout found with that ID<br>";
			return;
		}

		$first = $_POST['updFirstName'];
		$last  = $_POST['updLastName'];
		$exp   = $_POST['updExperience'];
		$cert  = $_POST['updCertificateCode'];
		$spec  = $_POST['updSpecialization'];
		$reg   = $_POST['updRegion'];

		//For empty input boxes, keep status quo
		if ($first === "") {
			$first = $row['FIRSTNAME'];
		}
		if ($last === "") {
			$last = $row['LASTNAME'];
		}
		if ($exp === "") {
			$exp = $row['EXPERIENCE'];
		}
		if ($cert === "") {
			$cert = $row['CERTIFICATECODE'];
		}
		if ($spec === "") {
			$spec = $row['SPECIALIZATION'];
		}
		if ($reg === "") {
			$reg = $row['REGION'];
		}

		$tuple = array(
			":bind1" => $first,
			":bind2" => $last,
			":bind3" => $exp,
			":bind4" => $cert,
			":bind5" => $spec,
			":bind6" => $reg,
			":bind7" => $id
		);

		$alltuples = array(
			$tuple
		);

		executeBoundSQL("UPDATE Scout SET firstName = :bind1, lastName = :bind2, experience = :bind3, certificateCode = :bind4, specialization = :bind5, region = :bind6 WHERE personID = :bind7", $alltuples);
		oci_commit($db_conn);

		if ($success) {
			echo "<br>Updated Scout Table successfully<br>";
			printResult(executePlainSQL("SELECT * FROM Scout ORDER BY personID"));
		} else {
			echo "<br>Failed to update Scout Table<br>";
		}
	}

    // chosen two relations for Join are Trial and Venue, filtering on trialStatus attribute.
    function handleJoinRequest() {
        $status = isset($_POST['joinStatus']) ? $_POST['joinStatus'] : "";

        $tuple = array(
            ":status" => $status
        );

        $alltuples = array($tuple);
        $result = executeBoundSQL(
            "SELECT T.trialID, T.trialDate, T.status, V.venueID, V.location
            FROM Trial T, Venue V
            WHERE T.venueID = V.venueID
            AND T.status = :status",
            $alltuples
        );
        printResult($result);
    }

    // ALL CODE BELOW THIS IS FOR REFERENCE FROM SAMPLE PROJECT

	function debugAlertMessage($message)
	{
		global $show_debug_alert_messages;

		if ($show_debug_alert_messages) {
			echo "<script type='text/javascript'>alert('" . $message . "');</script>";
		}
	}

	function executePlainSQL($cmdstr)
	{ //takes a plain (no bound variables) SQL command and executes it
		//echo "<br>running ".$cmdstr."<br>";
		global $db_conn, $success;

		$statement = oci_parse($db_conn, $cmdstr);
		//There are a set of comments at the end of the file that describe some of the OCI specific functions and how they work

		if (!$statement) {
			echo "<br>Cannot parse the following command: " . $cmdstr . "<br>";
			$e = OCI_Error($db_conn); // For oci_parse errors pass the connection handle
			echo htmlentities($e['message']);
			$success = False;
		}

		$r = oci_execute($statement, OCI_DEFAULT);
		if (!$r) {
			echo "<br>Cannot execute the following command: " . $cmdstr . "<br>";
			$e = oci_error($statement); // For oci_execute errors pass the statementhandle
			echo htmlentities($e['message']);
			$success = False;
		}

		return $statement;
	}

	function executeBoundSQL($cmdstr, $list)
	{
		/* Sometimes the same statement will be executed several times with different values for the variables involved in the query.
		In this case you don't need to create the statement several times. Bound variables cause a statement to only be
		parsed once and you can reuse the statement. This is also very useful in protecting against SQL injection.
		See the sample code below for how this function is used */

		global $db_conn, $success;
		$statement = oci_parse($db_conn, $cmdstr);

		if (!$statement) {
			echo "<br>Cannot parse the following command: " . $cmdstr . "<br>";
			$e = OCI_Error($db_conn);
			echo htmlentities($e['message']);
			$success = False;
		}

		foreach ($list as $tuple) {
			foreach ($tuple as $bind => $val) {
				//echo $val;
				//echo "<br>".$bind."<br>";
				oci_bind_by_name($statement, $bind, $val);
				unset($val); //make sure you do not remove this. Otherwise $val will remain in an array object wrapper which will not be recognized by Oracle as a proper datatype
			}

			$r = oci_execute($statement, OCI_DEFAULT);
			if (!$r) {
				echo "<br>Cannot execute the following command: " . $cmdstr . "<br>";
				$e = OCI_Error($statement); // For oci_execute errors, pass the statementhandle
				echo htmlentities($e['message']);
				echo "<br>";
				$success = False;
			}

            return $statement;
		}
	}

	function printResult($result)
	{ //prints results from a select statement
        echo "<p><strong>Retrieved Data:</strong></p>";
        echo "<table>";

        $header = true;
		while ($row = OCI_Fetch_Array($result, OCI_ASSOC)) {
            if ($header) {
                echo "<tr>";
                foreach($row as $key => $val) {
                    echo "<th>" . $key . "</th>";
                }
                echo "</tr>";
                $header = false;
            }

            echo "<tr>";
            foreach($row as $key => $val) {
                echo "<td>" . $val . "</td>";
            }
            echo "</tr>";
		}

		echo "</table>";
	}

	function connectToDB()
	{
		global $db_conn;
		global $config;

		// Your username is ora_(CWL_ID) and the password is a(student number). For example,
		// ora_platypus is the username and a12345678 is the password.
		// $db_conn = oci_connect("ora_cwl", "a12345678", "dbhost.students.cs.ubc.ca:1522/stu");
		$db_conn = oci_connect($config["dbuser"], $config["dbpassword"], $config["dbserver"]);

		if ($db_conn) {
			debugAlertMessage("Database is Connected");
			return true;
		} else {
			debugAlertMessage("Cannot connect to Database");
			$e = OCI_Error(); // For oci_connect errors pass no handle
			echo htmlentities($e['message']);
			return false;
		}
	}

	function disconnectFromDB()
	{
		global $db_conn;

		debugAlertMessage("Disconnect from Database");
		oci_close($db_conn);
	}

	

	// HANDLE ALL POST ROUTES
	// A better coding practice is to have one method that reroutes your requests accordingly. It will make it easier to add/remove functionality.
	function handlePOSTRequest()
	{
        if (array_key_exists('testConnectionSubmit', $_POST)) {
			testConnection();
			return;
		}

		if (connectToDB()) {
			if (array_key_exists('deleteRequest', $_POST)) {
				handleDeleteRequest();
			} else if (array_key_exists('updateRequest', $_POST)) {
				handleUpdateRequest();
			} else if (array_key_exists('insertRequest', $_POST)) {
				handleInsertRequest();
			} else if (array_key_exists('viewTableRequest', $_POST)) {
                handleViewTableRequest();
            } else if (array_key_exists('selectionSubmit', $_POST)) {
                handleSelectionRequest();
            } else if (array_key_exists('groupBySubmit', $_POST)) {
				handleGroupByRequest();
			} else if (array_key_exists('havingSubmit', $_POST)) {
				handleHavingRequest();
			} else if (array_key_exists('projectionSubmit', $_POST)) {
                handleProjectionRequest();
			} 
			 else if (array_key_exists('nestedAggregationSubmit', $_POST)) {
				handleNestedAggregationRequest();
			}
			 else if (array_key_exists('divisionSubmit', $_POST)) {
				handleDivisionRequest();
			} else if(array_key_exists('joinSubmit', $_POST)) {
                handleJoinRequest();
            }
			disconnectFromDB();
        }
	}

    
    if(!empty($_POST)) {
        handlePOSTRequest();
    } else if (!empty($_GET)) {
        handleGETRequest();
    }

	// End PHP parsing and send the rest of the HTML content
	?>
</body>

</html>
