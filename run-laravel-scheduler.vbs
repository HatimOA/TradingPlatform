
Set fso = CreateObject("Scripting.FileSystemObject")
Set shell = CreateObject("WScript.Shell")

projectDir = fso.GetParentFolderName(WScript.ScriptFullName)

shell.CurrentDirectory = projectDir

shell.Run """" & projectDir & "\run-laravel-scheduler.bat" & """", 0, False
