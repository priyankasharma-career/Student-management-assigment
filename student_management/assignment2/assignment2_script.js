let todos = [];

let editIndex = null;

function addTodo(){

    let task =
    document.getElementById("taskInput").value;

    if(task.trim() == ""){

        document.getElementById("taskError")
        .innerHTML = "Task is required";

        return;
    }

    document.getElementById("taskError").innerHTML = "";

    todos.push({

        task:task,
        completed:false

    });

    document.getElementById("taskInput").value="";
    displayTodos();
}

function displayTodos(){

    let html = "";

    todos.forEach((todo,index)=>{

        html += `

        <li>

            <span style="
            text-decoration:
            ${todo.completed ? 'line-through':'none'}
            ">
            ${todo.task}
            </span>
            <button onclick="editTodo(${index})">Edit</button>
            <button onclick="deleteTodo(${index})">Delete</button>
            <button onclick="completeTodo(${index})">Complete</button>

        </li>
        `;
    });

    document.getElementById("todoList").innerHTML = html;
}

function deleteTodo(index){

    todos.splice(index,1);
    displayTodos();
}

function completeTodo(index){

    todos[index].completed = true;
    displayTodos();
}

function editTodo(index){
    editIndex = index;
    document.getElementById("editTaskInput")
    .value = todos[index].task;
    document.getElementById("editSection")
    .style.display = "block";
}

function updateTask(){

    let updatedTask =
    document.getElementById("editTaskInput").value;
    if(updatedTask.trim() == ""){

        alert("Task is required");
        return;
    }

    todos[editIndex].task = updatedTask;
    displayTodos();
    document.getElementById("editSection").style.display = "none";
}

function cancelEdit(){

    document.getElementById("editSection").style.display = "none";
}