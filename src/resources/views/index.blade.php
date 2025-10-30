@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{asset('css/index.css')}}">
@endsection

@section('content')

<!--ステータス-->
<div class="statuses">
    <!--成功メッセージ-->
    @if(session('message'))
    <div class="status status--success">
        {{session('message')}}
    </div>
    @endif

    <!--エラーメッセージ-->
    @if($errors->any())
    <div class="status status--error">
        <ul>
            @foreach($errors->all() as $error)
                <li>{{$error}}</li>
            @endforeach
        </ul>
    </div>
    @endif

</div>

<div class="content">
    <!--フォーム-->
    <div class="form">

        <form action="/todos" class="form__body" method="POST">
            @csrf

            <div class="form__item">
                <input class="form__input" type="text" name="content" >
            </div>

            <button class="form__buttons" type='submit'>作成</button>

        </form>

    </div>

    <!--todoリスト-->
    <div class="list">

        <table class="list__inner">
            <tr class="list__items">
                <th class="list__title-text">
                    Todo
                </th>
            </tr>
            @foreach($todos as $todo)
            <tr class="list__items">
                <td class="list__text">
                    <form class="list__form" action="/todos/update" method="POST">
                        @method('PATCH')
                        @csrf
                        <input class="list__input" type="text" name='content' value="{{ $todo->content }}">
                        <input type="hidden" name="id" value="{{ $todo['id'] }}">
                        <div>
                            <button class="list__button list__button--update">
                            更新
                            </button>
                        </div>
                    </form>
                </td>

                <td class="list__actions">
                    <form class="list__buttons" action="/todos/delete" method="POST">
                        @method('DELETE')
                        @csrf
                        <input type="hidden" name="id" value="{{ $todo['id'] }}">
                        <button class="list__button list__button--delete">
                            削除
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach

        </table>

    </div>
</div>
@endsection