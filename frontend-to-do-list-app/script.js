// Select the tags i need
const pageBody = document.getElementById("page_body");
const task =document.getElementById("task_text"); //read the task info from html
const completed =document.getElementById("complete_cb")// read the status from html
const table =document.getElementById("view_table")

//variables
let rowId=0;


//functons

function addTask() //add new task to array
{
    //adding row and cells 
  var row = table.insertRow(table.rows.length);
  var cell1 = row.insertCell(0);
  var cell2 = row.insertCell(1);
  //setting text to the cells
  cell1.innerHTML = task.value;
  cell2.innerHTML = Boolean(completed.checked);
  //cleaning the form
  this.clearForm();

  //adding event listner to every row to become clickable
  this.addClickListner(row.rowIndex)

}  

function editTask() //edit a selected task
{
    //if rowid >0 then we have data to edit
    if(rowId> 0)
        {
            const myRow = table.rows[rowId];
            myRow.cells[0].innerText = task.value;
            myRow.cells[1].innerText = Boolean(completed.checked);

            this.clearForm();//this will clear form
        }
    else// tell user he didnt click a row
        {
            alert("please select a task from the list below","Input Error");
        }


}

function markCompleted()//mark a task completed
{
    if(rowId> 0)
        {
            const myRow = table.rows[rowId];
            myRow.cells[1].innerText = "true"
           
            this.clearForm();
        }
    else
        {
            alert("please select a task from the list below");
        }

}

function deleteTask()//delete a task
{
    if(rowId> 0)
        {

            table.deleteRow(rowId);          
            this.clearForm();
            alert("Task Deleted Successfuly");

        }
    else
        {
            alert("please select a task from the list below");
        }

}



function toggleTheme() //change theme between light and dark
{ 
    pageBody.classList.toggle("dark-theme");
    pageBody.classList.toggle("light-theme");
}

function addClickListner(i)//this will add the
{
    table.rows[i].addEventListener("click", 
        function()
        {
            const rowIndex = this.rowIndex ;  // subtract 1 to ignore header
            const cells = this.cells;
            rowId=rowIndex;
            task.value=cells[0].innerText;
            if (cells[1].innerText=="true")
                {
                    completed.checked=true;
                }
            else
                {completed.checked=false;}
        });
}

function clearForm()
{
    task.value= null;
    rowId=0;
    completed.checked=false;
}