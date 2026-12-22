# Minimum Viable Product Design Document
<sub>~~i'm not using word f u~~</sub>

## Overview
| | |
|-|-|
|**Idea:**      |kanban board. think [trello](https://trello.com/home), [jira](https://www.atlassian.com/software/jira).|
|**Purpose:**   |task management                           |
|**Users:**     |developers, artists, project managers, w/e|

## Database design
![](./model.drawio.png)
order columns determine placement

## Controllers

one.

<details><summary>see more</summary>

- home/landing page is hardcoded in `routes/web.php`.

|URI|HTTP protocol|Method name|Description|
|---|-------------|-----------|-----------|
|[/]()|**`GET`**|--|homepage.|

- `BoardController`, responsible for all CRUD queries over HTTP.

|URI|HTTP protocol|Method name|Description|
|---|-------------|-----------|-----------|
|[/boards]()|**`GET`**|`index()`|Lists all registered kanban boards as clickable cards|
|[/boards/new]()|**`POST`**|`store_board()`|receives form for new board, validates & creates it|
| | | | |
|[/boards/{id}]()|**`GET`**|`kanban()`|Displays 1 kanban board's cols and tasks|
|[/boards/{id}]()|**`POST`**|`store_task()`|registers new task card to board and column|
|[/boards/{id}]()|**`PUT`**|`update_task()`|updates task card details|
|[/boards/{id}/tasks/reorder]()|**`PUT`**|`update_task_order()`|allows to move cards within and between cols|
| | | | |
|[/boards/{id}/edit]()|**`GET`**|`edit()`|Displays edit form for board details (board and col C~~R~~UD)|
|[/boards/{id}/edit]()|**`POST`**|`store_column()`|registers new column to board, with its order included|
|[/boards/{id}/edit]()|**`PUT`**|`update_board_and_col()`|updates board and col details|
| | | | |
|[/boards/{id}]()|**`DELETE`**|`delete()`|receives various delete requests, and delegates based on request|
|--|--|`delete_board()`|deletes board|
|--|--|`delete_col()`|deletes column|
|--|--|`delete_task()`|deletes task|

</details>

all forms are displayed through minimal JS, not separate pages. because why wouldn't you?

## Mockups

made for the main `BoardController` views. plan for forms was floating modals with form fields in a column.

<details><summary>see them</summary>

### [`/boards`]()
![](./mockup-index.drawio.png)

### [`/boards/{id}`]()
![](./mockup-kanban.drawio.png)

### [`/boards/{id}/edit`]()
![](./mockup-kanban-edit.drawio.png)

</details>
