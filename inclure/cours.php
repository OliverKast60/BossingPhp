<style>
    *{
        margin: 0px;
        padding: 0px;
        font-family: Arial, Helvetica, sans-serif;
    }
    nav{
        background-color: #fff;
        position: sticky;
        top: 0px;
    }
    nav ul{
        display: flex;
        flex-flow: nowrap;
        list-style-type: none;
    }
    nav li{
        flex: 1 1 auto;
        text-align: center;
    }
    nav a{
        display: block;
        text-decoration: none;
        color: #333;
        border-bottom: 2px solid transparent;
        margin: 10px;
    }

    nav a:hover{
        color: rgb(99, 71, 18);
        border-bottom: 2px solid rgb(42, 36, 2);
    }

    form{
        width: 100%;
        background-color: rgba(220, 220, 0, 0.2);
        padding: 5px 0px;
    }
    .c100{
        width: 100%;
        margin: 20px;
    }

    label{
        display: inline-block;
        min-width: 25%;
    }

    input[type="submit"]{
        color: rgb(200, 100, 0);
        border-radius: 5px;
        padding: 5px 10px;
        font-size: 14px;
        border: 2px solid rgb(200, 100, 0);
    }

    input[type="submit"]:hover{
        background-color: rgb(200, 100, 0);
        color: #fff;
        cursor: pointer;
        box-shadow: 0px 0px 5px 0px #777;
    }

</style>
