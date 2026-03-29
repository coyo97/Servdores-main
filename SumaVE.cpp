#include<iostream>
#include<cstdlib>
#include<string>
using namespace std;
int main(){
    int a,b,c;
    char *AA=getenv("AA");
    char *BB=getenv("BB");   
    a=stoi(AA);
    b=stoi(BB);
    c=a+b;
    cout<<"suma "<<c<<endl;
    return 0;
}